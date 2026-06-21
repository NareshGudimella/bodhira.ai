<?php

namespace App\Http\Controllers\Api\V1\Student;

use App\Http\Controllers\Api\V1\ApiController;
use App\Models\AiChatSession;
use App\Services\AiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AiApiController extends ApiController
{
    public function __construct(protected AiService $service) {}

    public function sessions(Request $request): JsonResponse
    {
        $sessions = $this->service->sessions($request->user());
        return $this->ok($sessions->map(fn ($s) => [
            'id' => $s->id,
            'title' => $s->title,
            'mode' => $s->mode,
            'messages_count' => $s->messages_count,
            'last_message_at' => $s->last_message_at?->toIso8601String(),
            'updated_at' => $s->updated_at?->toIso8601String(),
        ]));
    }

    public function startSession(Request $request): JsonResponse
    {
        $data = $request->validate([
            'title' => ['nullable', 'string', 'max:160'],
            'body' => ['nullable', 'string', 'max:4000'],
        ]);

        if (! empty($data['body']) && $this->service->remainingTokens($request->user()) <= 0) {
            return $this->fail('Daily AI token limit reached. Resets tomorrow.', 429);
        }

        $session = $this->service->startSession($request->user(), $data['title'] ?? null);
        $messages = [];
        if (! empty($data['body'])) {
            [$user, $assistant] = $this->service->sendMessage($session, trim($data['body']));
            $messages = [$user, $assistant];
        }

        return $this->ok([
            'session' => [
                'id' => $session->id,
                'title' => $session->fresh()->title,
                'last_message_at' => $session->last_message_at?->toIso8601String(),
            ],
            'messages' => array_map(fn ($m) => [
                'id' => $m->id,
                'role' => $m->role,
                'content' => $m->content,
                'created_at' => $m->created_at?->toIso8601String(),
            ], $messages),
            'tokens' => $this->service->tokenStatus($request->user()),
        ], 'Session started.', 201);
    }

    public function show(Request $request, AiChatSession $session): JsonResponse
    {
        $this->guard($request, $session);
        $messages = $this->service->messages($session);
        return $this->ok([
            'session' => [
                'id' => $session->id,
                'title' => $session->title,
                'last_message_at' => $session->last_message_at?->toIso8601String(),
            ],
            'messages' => $messages->map(fn ($m) => [
                'id' => $m->id,
                'role' => $m->role,
                'content' => $m->content,
                'tokens' => $m->tokens,
                'created_at' => $m->created_at?->toIso8601String(),
            ]),
        ]);
    }

    public function reply(Request $request, AiChatSession $session): JsonResponse
    {
        $this->guard($request, $session);
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        if ($this->service->remainingTokens($request->user()) <= 0) {
            return $this->fail('Daily AI token limit reached. Resets tomorrow.', 429);
        }

        [$user, $assistant] = $this->service->sendMessage($session, trim($data['body']));
        return $this->ok([
            'user' => [
                'id' => $user->id, 'role' => 'user', 'content' => $user->content,
                'created_at' => $user->created_at?->toIso8601String(),
            ],
            'assistant' => [
                'id' => $assistant->id, 'role' => 'assistant', 'content' => $assistant->content,
                'created_at' => $assistant->created_at?->toIso8601String(),
            ],
            'tokens' => $this->service->tokenStatus($request->user()),
        ], 'Reply generated.');
    }

    public function recommendations(Request $request): JsonResponse
    {
        return $this->ok($this->service->recommendations($request->user()));
    }

    protected function guard(Request $request, AiChatSession $session): void
    {
        if ($session->user_id !== $request->user()->id) {
            abort(403, 'Not your conversation.');
        }
    }
}
