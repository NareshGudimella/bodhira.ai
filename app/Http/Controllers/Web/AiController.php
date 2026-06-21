<?php

namespace App\Http\Controllers\Web;

use App\Exceptions\AiTokenLimitException;
use App\Http\Controllers\Controller;
use App\Models\AiChatSession;
use App\Models\User;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AiController extends Controller
{
    public function __construct(protected AiService $service) {}

    public function index()
    {
        /** @var User $u */
        $u = Auth::user();
        $sessions = $this->service->sessions($u);
        $current = $sessions->first();
        $messages = $current ? $this->service->messages($current) : collect();
        $tokens = $this->service->tokenStatus($u);
        return view('student.ai', compact('sessions', 'current', 'messages', 'tokens'));
    }

    public function show(AiChatSession $session)
    {
        $this->guard($session);
        $sessions = $this->service->sessions(Auth::user());
        $current = $session;
        $messages = $this->service->messages($session);
        $tokens = $this->service->tokenStatus(Auth::user());
        return view('student.ai', compact('sessions', 'current', 'messages', 'tokens'));
    }

    public function start(Request $request)
    {
        /** @var User $u */
        $u = Auth::user();

        if ($this->service->remainingTokens($u) <= 0) {
            return back()->with('status', 'Daily AI token limit reached. Your allowance resets tomorrow.');
        }

        $session = $this->service->startSession($u);
        if ($body = trim((string) $request->input('body'))) {
            $this->service->sendMessage($session, $body);
        }
        return redirect()->route('student.ai.show', $session);
    }

    public function reply(Request $request, AiChatSession $session)
    {
        $this->guard($session);
        $data = $request->validate(['body' => ['required', 'string', 'max:4000']]);

        try {
            $this->service->sendMessage($session, trim($data['body']));
        } catch (AiTokenLimitException $e) {
            return back()->with('status', $e->getMessage());
        }

        return redirect()->route('student.ai.show', $session);
    }

    protected function guard(AiChatSession $session): void
    {
        if ($session->user_id !== Auth::id()) abort(403);
    }
}
