<?php

namespace App\Http\Controllers\Api\V1\Chat;

use App\Enums\Role;
use App\Http\Controllers\Api\V1\ApiController;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Parent ↔ teacher direct messaging for the mobile app. Mirrors the web
 * ChatController (App\Http\Controllers\Web\ChatController) over JSON.
 */
class ChatApiController extends ApiController
{
    /** List the signed-in user's conversations, newest activity first. */
    public function index(Request $request): JsonResponse
    {
        $me = $request->user()->id;

        $conversations = Conversation::query()
            ->where(fn ($q) => $q->where('user_one_id', $me)->orWhere('user_two_id', $me))
            ->with(['userOne', 'userTwo'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->where('sender_id', '!=', $me)->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        $latest = Message::whereIn('conversation_id', $conversations->pluck('id'))
            ->get()->groupBy('conversation_id')
            ->map(fn ($group) => $group->sortByDesc('id')->first());

        return $this->ok(
            $conversations->map(fn ($c) => $this->conversationSummary($c, $me, $latest->get($c->id)))->values()
        );
    }

    /** Open a thread: returns the partner + ordered messages, and marks the
     *  other person's messages read. */
    public function show(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user()->id;
        if (! $conversation->hasParticipant($me)) {
            return $this->fail('You are not part of this conversation.', 403);
        }

        $conversation->messages()
            ->where('sender_id', '!=', $me)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $messages = $conversation->messages()->orderBy('id')->get()
            ->map(fn ($m) => $this->messageItem($m, $me))->values();

        return $this->ok([
            'conversation' => [
                'id' => $conversation->id,
                'partner' => $this->partner($conversation->other($me)),
            ],
            'messages' => $messages,
        ]);
    }

    /** Post a message into a conversation; returns the created message. */
    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $me = $request->user()->id;
        if (! $conversation->hasParticipant($me)) {
            return $this->fail('You are not part of this conversation.', 403);
        }

        $data = $request->validate(['body' => ['required', 'string', 'max:5000']]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $me,
            'body' => $data['body'],
        ]);
        $conversation->forceFill(['last_message_at' => now()])->save();

        return $this->ok($this->messageItem($message, $me), 'Message sent.', 201);
    }

    /** Parent → open (or create) the chat with their child's class teacher. */
    public function withTeacher(Request $request, User $student): JsonResponse
    {
        $me = $request->user();
        if (! ($me->isParent() && $me->children()->whereKey($student->id)->exists())) {
            return $this->fail('You are not allowed to message this teacher.', 403);
        }

        $teacher = $student->enrolledClasses()->with('classTeacher')->get()
            ->pluck('classTeacher')->filter()->first();

        if (! $teacher) {
            return $this->fail('No class teacher is assigned to '.$student->name.' yet.', 404);
        }

        $conversation = Conversation::between($me->id, $teacher->id);

        return $this->ok(['id' => $conversation->id, 'partner' => $this->partner($teacher)]);
    }

    /** Teacher → open (or create) the chat with a student's parent. */
    public function withParent(Request $request, User $student): JsonResponse
    {
        $me = $request->user();
        if (! ($me->isTeacher() && $student->enrolledClasses()->where('class_teacher_id', $me->id)->exists())) {
            return $this->fail('You are not allowed to message this parent.', 403);
        }

        $parent = $student->parents()->first();

        if (! $parent) {
            return $this->fail('No parent is linked to '.$student->name.' yet.', 404);
        }

        $conversation = Conversation::between($me->id, $parent->id);

        return $this->ok(['id' => $conversation->id, 'partner' => $this->partner($parent)]);
    }

    /**
     * People the signed-in user can start a chat with — used to begin a new
     * conversation. Parents see their children's class teachers; teachers see
     * the parents of students in the classes they teach.
     */
    public function contacts(Request $request): JsonResponse
    {
        $me = $request->user();
        $out = [];

        if ($me->isParent()) {
            foreach ($me->children()->get() as $child) {
                $teacher = $child->enrolledClasses()->with('classTeacher')->get()
                    ->pluck('classTeacher')->filter()->first();
                if ($teacher) {
                    $out[] = [
                        'start' => 'with-teacher',
                        'student' => ['id' => $child->id, 'name' => $child->name],
                        'partner' => $this->partner($teacher),
                    ];
                }
            }
        } elseif ($me->isTeacher()) {
            $seen = [];
            $classes = $me->classesTaught()->with('students.parents')->get();
            foreach ($classes as $class) {
                foreach ($class->students as $student) {
                    $parent = $student->parents->first();
                    if ($parent && ! in_array($parent->id, $seen, true)) {
                        $seen[] = $parent->id;
                        $out[] = [
                            'start' => 'with-parent',
                            'student' => ['id' => $student->id, 'name' => $student->name],
                            'partner' => $this->partner($parent),
                        ];
                    }
                }
            }
        }

        return $this->ok($out);
    }

    // ── Shapers ──────────────────────────────────────────────────────────────

    protected function conversationSummary(Conversation $c, int $me, ?Message $preview): array
    {
        return [
            'id' => $c->id,
            'partner' => $this->partner($c->other($me)),
            'last_message_at' => $c->last_message_at?->toIso8601String(),
            'unread_count' => (int) ($c->unread_count ?? 0),
            'preview' => $preview ? [
                'body' => $preview->body,
                'mine' => $preview->sender_id === $me,
                'time' => $preview->created_at?->format('g:i A'),
            ] : null,
        ];
    }

    protected function messageItem(Message $m, int $me): array
    {
        return [
            'id' => $m->id,
            'body' => $m->body,
            'mine' => $m->sender_id === $me,
            'read' => $m->read_at !== null,
            'created_at' => $m->created_at?->toIso8601String(),
            'time' => $m->created_at?->format('g:i A'),
        ];
    }

    protected function partner(?User $u): ?array
    {
        if (! $u) {
            return null;
        }

        return [
            'id' => $u->id,
            'name' => $u->name,
            'role' => $u->role?->value,
            'role_label' => $u->role instanceof Role ? $u->role->label() : null,
            'avatar' => $u->avatar,
        ];
    }
}
