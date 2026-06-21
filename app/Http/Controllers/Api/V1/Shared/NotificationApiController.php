<?php

namespace App\Http\Controllers\Api\V1\Shared;

use App\Http\Controllers\Api\V1\ApiController;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotificationApiController extends ApiController
{
    public function index(Request $request): JsonResponse
    {
        $page = $request->user()->notifications()->paginate(25);
        return $this->ok($page->getCollection()->map(fn ($n) => [
            'id' => $n->id,
            'type' => $n->data['type'] ?? null,
            'icon' => $n->data['icon'] ?? '🔔',
            'title' => $n->data['title'] ?? null,
            'body' => $n->data['body'] ?? null,
            'meta' => $n->data['meta'] ?? [],
            'url' => $n->data['url'] ?? null,
            'read_at' => $n->read_at?->toIso8601String(),
            'created_at' => $n->created_at?->toIso8601String(),
        ]), null, 200, [
            'current_page' => $page->currentPage(),
            'per_page' => $page->perPage(),
            'total' => $page->total(),
            'last_page' => $page->lastPage(),
            'unread_count' => $request->user()->unreadNotifications()->count(),
        ]);
    }

    public function markRead(Request $request, string $id): JsonResponse
    {
        $n = $request->user()->notifications()->where('id', $id)->firstOrFail();
        $n->markAsRead();
        return $this->ok(null, 'Notification marked read.');
    }

    public function markAllRead(Request $request): JsonResponse
    {
        $count = $request->user()->unreadNotifications()->count();
        $request->user()->unreadNotifications->markAsRead();
        return $this->ok(['marked' => $count], 'All read.');
    }
}
