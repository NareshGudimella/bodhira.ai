<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    /** "My Chats" — list of conversations for the signed-in user. */
    public function index()
    {
        return view('chat.index', $this->paneData(null));
    }

    /** Open a conversation thread (WhatsApp-style two-pane view). */
    public function show(Conversation $conversation)
    {
        $me = Auth::id();
        abort_unless($conversation->hasParticipant($me), 403);

        // Mark the other person's messages as read.
        $conversation->messages()
            ->where('sender_id', '!=', $me)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('chat.index', $this->paneData($conversation));
    }

    /** Post a new message into a conversation. */
    public function send(Request $request, Conversation $conversation)
    {
        $me = Auth::id();
        abort_unless($conversation->hasParticipant($me), 403);

        $data = $request->validate([
            'body' => ['required', 'string', 'max:5000'],
        ]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_id' => $me,
            'body' => $data['body'],
        ]);

        $conversation->forceFill(['last_message_at' => now()])->save();

        // Dynamic (AJAX) send — return the new message as JSON so the client can
        // append the bubble instantly without a full page reload.
        if ($request->wantsJson()) {
            return response()->json([
                'id'   => $message->id,
                'body' => $message->body,
                'time' => $message->created_at->format('g:i A'),
                'read' => false,
            ]);
        }

        return redirect()->route('chat.show', $conversation);
    }

    /** Parent → open (or reuse) the chat with their child's class teacher. */
    public function withTeacher(User $student)
    {
        $me = Auth::user();
        abort_unless($me->isParent() && $me->children()->whereKey($student->id)->exists(), 403);

        $teacher = $student->enrolledClasses()->with('classTeacher')->get()
            ->pluck('classTeacher')->filter()->first();

        if (! $teacher) {
            return redirect()->route('chat.index')
                ->with('status', 'No class teacher is assigned to '.$student->name.' yet.');
        }

        return redirect()->route('chat.show', Conversation::between($me->id, $teacher->id));
    }

    /** Teacher → open (or reuse) the chat with a student's parent. */
    public function withParent(User $student)
    {
        $me = Auth::user();
        abort_unless(
            $me->isTeacher() && $student->enrolledClasses()->where('class_teacher_id', $me->id)->exists(),
            403
        );

        $parent = $student->parents()->first();

        if (! $parent) {
            return redirect()->route('chat.index')
                ->with('status', 'No parent is linked to '.$student->name.' yet.');
        }

        return redirect()->route('chat.show', Conversation::between($me->id, $parent->id));
    }

    /**
     * Shared data for the two-pane view: the conversation list plus the
     * currently-open thread (if any).
     */
    protected function paneData(?Conversation $active): array
    {
        $me = Auth::id();

        $conversations = Conversation::query()
            ->where('user_one_id', $me)->orWhere('user_two_id', $me)
            ->with(['userOne', 'userTwo'])
            ->withCount(['messages as unread_count' => fn ($q) => $q->where('sender_id', '!=', $me)->whereNull('read_at')])
            ->orderByDesc('last_message_at')
            ->orderByDesc('id')
            ->get();

        // Latest message preview per conversation (single query).
        $latest = Message::whereIn('conversation_id', $conversations->pluck('id'))
            ->get()->groupBy('conversation_id')
            ->map(fn ($group) => $group->sortByDesc('id')->first());

        $conversations->each(function ($c) use ($me, $latest) {
            $c->setAttribute('partner', $c->other($me));
            $c->setAttribute('preview', $latest->get($c->id));
        });

        $messages = collect();
        if ($active) {
            $messages = $active->messages()->with('sender')->orderBy('id')->get();
            $active->setAttribute('partner', $active->other($me));
        }

        return [
            'layout' => 'layouts.'.Auth::user()->role->value,
            'conversations' => $conversations,
            'active' => $active,
            'messages' => $messages,
        ];
    }
}
