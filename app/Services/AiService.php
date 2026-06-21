<?php

namespace App\Services;

use Anthropic\Client as AnthropicClient;
use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Models\LessonProgress;
use App\Models\QuizAttempt;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

/**
 * AI service. Calls Anthropic Claude when ANTHROPIC_API_KEY is set; falls back
 * to a topic-aware canned response if the key is missing or the call fails.
 */
class AiService
{
    protected const SYSTEM_PROMPT = <<<'TXT'
        You are Bodhira, a friendly and encouraging AI tutor for K-12 students in India.

        Style:
        - Concise. 4-6 short paragraphs max unless the student asks for depth.
        - Use **bold** to highlight key terms (Markdown style). Use bullet lists where helpful.
        - Explain concepts step by step, like a patient teacher.
        - When solving math, show each step.
        - End with a short check-in question to keep the conversation going.

        Boundaries:
        - Stay focused on academics, study skills, and exam prep.
        - If asked something off-topic or unsafe, gently redirect to learning.
        - Don't claim to be human. Don't share private user data.
        TXT;

    public function sessions(User $user): Collection
    {
        return $user->aiChatSessions()
            ->withCount('messages')
            ->orderByDesc('last_message_at')
            ->orderByDesc('updated_at')
            ->get();
    }

    public function startSession(User $user, ?string $title = null, ?string $mode = 'chat'): AiChatSession
    {
        return AiChatSession::create([
            'user_id' => $user->id,
            'title' => $title ?: 'New conversation',
            'mode' => $mode ?: 'chat',
            'last_message_at' => now(),
        ]);
    }

    public function messages(AiChatSession $session): Collection
    {
        return $session->messages()->orderBy('id')->get();
    }

    /** Tokens this user has spent on the AI tutor today (all sessions). */
    public function tokensUsedToday(User $user): int
    {
        return (int) AiChatMessage::whereHas('session', fn ($q) => $q->where('user_id', $user->id))
            ->whereDate('created_at', today())
            ->sum('tokens');
    }

    /** Daily allowance: the student's school override, else the platform default. */
    public function dailyTokenLimit(User $user): int
    {
        $limit = $user->school?->ai_daily_token_limit;

        return (int) ($limit ?: config('app.ai_daily_token_limit', 5000));
    }

    public function remainingTokens(User $user): int
    {
        return max(0, $this->dailyTokenLimit($user) - $this->tokensUsedToday($user));
    }

    /** Token meter for the chat UI: limit / used / remaining / percent. */
    public function tokenStatus(User $user): array
    {
        $limit = $this->dailyTokenLimit($user);
        $used = min($limit, $this->tokensUsedToday($user));

        return [
            'limit' => $limit,
            'used' => $used,
            'remaining' => max(0, $limit - $used),
            'percent' => $limit > 0 ? (int) round($used / $limit * 100) : 100,
        ];
    }

    public function sendMessage(AiChatSession $session, string $body): array
    {
        // Enforce the per-student daily token budget.
        $owner = $session->user;
        if ($owner && $this->remainingTokens($owner) <= 0) {
            throw new \App\Exceptions\AiTokenLimitException(
                'Daily AI token limit reached. Your allowance resets tomorrow.'
            );
        }

        $user = AiChatMessage::create([
            'session_id' => $session->id,
            'role' => 'user',
            'content' => $body,
            'tokens' => $this->approxTokens($body),
        ]);

        // Update session title from the first user message
        if ($session->messages()->where('role', 'user')->count() === 1 && (empty($session->title) || $session->title === 'New conversation')) {
            $session->title = Str::limit(trim($body), 60, '…');
        }

        $reply = $this->generateAssistantResponse($session, $body);
        $assistant = AiChatMessage::create([
            'session_id' => $session->id,
            'role' => 'assistant',
            'content' => $reply,
            'tokens' => $this->approxTokens($reply),
        ]);

        $session->last_message_at = now();
        $session->save();

        return [$user, $assistant];
    }

    /**
     * Returns the assistant's response. Uses Anthropic if ANTHROPIC_API_KEY is
     * set; otherwise falls back to the topic-aware stub. If the Anthropic call
     * fails for any reason, also falls back.
     */
    public function generateAssistantResponse(AiChatSession $session, string $question): string
    {
        $key = trim((string) env('ANTHROPIC_API_KEY'));
        if ($key !== '') {
            try {
                return $this->liveAnthropicResponse($session, $question);
            } catch (Throwable $e) {
                Log::warning('Anthropic call failed; falling back to stub', [
                    'error' => $e->getMessage(),
                    'session_id' => $session->id,
                ]);
            }
        }

        return $this->stubResponse($question);
    }

    /** Real call to Anthropic Messages API. */
    protected function liveAnthropicResponse(AiChatSession $session, string $question): string
    {
        $client = new AnthropicClient();
        $model = (string) (env('ANTHROPIC_MODEL') ?: 'claude-haiku-4-5-20251001');
        $maxTokens = (int) (env('ANTHROPIC_MAX_TOKENS') ?: 1024);

        // Build conversation: last 10 turns from history + the new question.
        $history = $session->messages()
            ->whereIn('role', ['user', 'assistant'])
            ->orderByDesc('id')->limit(10)->get()
            ->reverse()->values();

        $messages = $history->map(fn ($m) => [
            'role' => $m->role,
            'content' => $m->content,
        ])->all();
        $messages[] = ['role' => 'user', 'content' => $question];

        $resp = $client->messages->create(
            maxTokens: $maxTokens,
            messages: $messages,
            model: $model,
            system: self::SYSTEM_PROMPT,
        );

        $text = '';
        foreach (($resp->content ?? []) as $block) {
            if (is_object($block) && isset($block->text)) {
                $text .= $block->text;
            } elseif (is_array($block) && ($block['type'] ?? null) === 'text') {
                $text .= $block['text'] ?? '';
            }
        }

        return trim($text) !== ''
            ? trim($text)
            : $this->stubResponse($question);
    }

    /** Topic-aware canned fallback. */
    protected function stubResponse(string $question): string
    {
        $q = strtolower($question);

        if (Str::contains($q, ['hello', 'hi ', 'hey', 'namaste'])) {
            return "Hi there! 👋 I'm your study companion. Ask me anything about your subjects — concepts, problems, or revision tips. What are you working on today?";
        }

        if (preg_match('/(\d+)\s*([+\-*\/xX])\s*(\d+)/', $question, $m)) {
            $a = (int) $m[1];
            $op = $m[2] === 'x' || $m[2] === 'X' ? '*' : $m[2];
            $b = (int) $m[3];
            $result = match ($op) {
                '+' => $a + $b,
                '-' => $a - $b,
                '*' => $a * $b,
                '/' => $b !== 0 ? $a / $b : null,
                default => null,
            };
            if ($result !== null) {
                return "Quick math: **{$m[1]} {$m[2]} {$m[3]} = {$result}**.\n\nIf you want to walk through the steps, share the problem in more detail and I'll explain each operation.";
            }
        }

        $topics = [
            ['keys' => ['photosynthesis'], 'reply' => "**Photosynthesis** is how plants convert sunlight into chemical energy:\n\n• Carbon dioxide + Water + Light → Glucose + Oxygen\n• Happens in chloroplasts, powered by chlorophyll\n• Two stages: light-dependent reactions and the Calvin cycle\n\nWant me to dive deeper into either stage?"],
            ['keys' => ['polynomial'], 'reply' => "A **polynomial** is an expression with terms made of constants and variables raised to whole-number powers, e.g. `2x² + 3x − 5`.\n\nKey concepts:\n• **Degree** — highest exponent (here, 2)\n• **Coefficients** — the numbers in front (2, 3, −5)\n• **Operations** — add/subtract by combining like terms; multiply by distributing\n\nShare a specific polynomial and I'll factor it with you."],
            ['keys' => ['newton', 'motion', 'force'], 'reply' => "**Newton's three laws of motion**:\n\n1. **Inertia** — an object stays at rest or in uniform motion unless a force acts on it.\n2. **F = m·a** — net force equals mass times acceleration.\n3. **Action-Reaction** — every action has an equal and opposite reaction.\n\nWhich one do you want to apply to a problem?"],
            ['keys' => ['fraction'], 'reply' => "**Fractions 101** — a fraction shows part of a whole: `numerator / denominator`.\n\n• To **add/subtract**: get a common denominator, then combine numerators.\n• To **multiply**: numerator × numerator, denominator × denominator.\n• To **divide**: multiply by the reciprocal (flip and multiply).\n\nGive me an example like `2/3 + 5/6` and I'll work it through."],
            ['keys' => ['quadratic'], 'reply' => "**Quadratic equation**: `ax² + bx + c = 0`.\n\nThree solving methods:\n1. **Factoring** — works when the equation factors nicely\n2. **Quadratic formula** — `x = (−b ± √(b² − 4ac)) / 2a`\n3. **Completing the square** — useful for derivations\n\nDrop your equation and I'll solve it step by step."],
            ['keys' => ['essay', 'paragraph', 'writing'], 'reply' => "Strong writing has three layers:\n\n1. **Hook** — grab attention in the first sentence\n2. **Body** — one clear idea per paragraph, supported with evidence\n3. **Close** — tie back to the hook, end with a takeaway\n\nWhat's your topic? Share a draft and I'll suggest edits."],
            ['keys' => ['cell', 'biology'], 'reply' => "The **cell** is the basic unit of life. Two broad types:\n\n• **Prokaryotic** (e.g. bacteria) — no nucleus, simpler structure\n• **Eukaryotic** (plants, animals, fungi) — nucleus + membrane-bound organelles\n\nKey organelles: nucleus, mitochondria, ribosomes, ER, Golgi. Want me to explain any specific one?"],
        ];

        foreach ($topics as $t) {
            if (Str::contains($q, $t['keys'])) {
                return $t['reply'];
            }
        }

        // Generic fallback — acknowledge the question and offer a structure to think about it
        $topic = Str::limit(trim($question), 80, '…');
        return "Good question — let's break **\"$topic\"** down together.\n\nA useful way to approach it:\n\n1. **What's being asked?** Restate the question in your own words.\n2. **What do you already know?** List the relevant facts or formulas.\n3. **What's the gap?** Identify what you need to find or prove.\n4. **Strategy** — pick the method (e.g. example, formula, comparison).\n\nShare which step you're stuck at and I'll guide you from there. *(This is a stub response — wire `ANTHROPIC_API_KEY` for live AI answers.)*";
    }

    public function recommendations(User $student): array
    {
        $attempts = QuizAttempt::with('quiz.subject')
            ->where('student_id', $student->id)
            ->where('status', 'submitted')->get();

        $bySubject = $attempts->groupBy(fn ($a) => $a->quiz?->subject?->id ?? 0);

        $weak = [];
        foreach ($bySubject as $group) {
            $first = $group->first();
            $subject = $first->quiz?->subject;
            if (! $subject) continue;
            $avg = (int) round($group->avg(fn ($a) => $a->total_marks > 0 ? $a->score / $a->total_marks * 100 : 0));
            if ($avg < 60) {
                $weak[] = [
                    'subject_id' => $subject->id,
                    'subject' => $subject->name,
                    'icon' => $subject->icon,
                    'color' => $subject->color,
                    'avg_percent' => $avg,
                    'suggestion' => "You're at {$avg}% in {$subject->name} — try the next practice chapter.",
                ];
            }
        }

        $unstarted = LessonProgress::where('student_id', $student->id)
            ->pluck('lesson_id');

        $nextLesson = \App\Models\Lesson::whereNotIn('id', $unstarted)
            ->whereHas('chapter.subject', function ($q) use ($student) {
                if ($student->school_id) $q->where('school_id', $student->school_id);
                if ($student->grade) $q->where('grade', $student->grade);
            })
            ->with('chapter.subject')
            ->orderBy('chapter_id')->orderBy('sort_order')
            ->first();

        return [
            'weak_areas' => $weak,
            'next_lesson' => $nextLesson ? [
                'id' => $nextLesson->id,
                'title' => $nextLesson->title,
                'subject' => $nextLesson->chapter?->subject?->name,
                'chapter' => $nextLesson->chapter?->title,
                'type' => $nextLesson->type,
            ] : null,
        ];
    }

    protected function approxTokens(string $text): int
    {
        return (int) max(1, ceil(mb_strlen($text) / 4));
    }
}
