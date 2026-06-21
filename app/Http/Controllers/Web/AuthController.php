<?php

namespace App\Http\Controllers\Web;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->dashboardFor(Auth::user()->role));
        }

        $schools = \App\Models\School::orderBy('name')->get(['id', 'name', 'code']);

        return view('auth.login', compact('schools'));
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $field = $this->detectField($data['identifier']);

        if (! Auth::attempt([$field => $data['identifier'], 'password' => $data['password']], (bool) ($data['remember'] ?? false))) {
            throw ValidationException::withMessages([
                'identifier' => 'These credentials do not match our records.',
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        // Account state gate — blocked / on-hold accounts cannot sign in.
        if (in_array($user->status, ['blocked', 'on_hold'], true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            throw ValidationException::withMessages([
                'identifier' => $user->status === 'blocked'
                    ? 'Your account has been blocked. Please contact your school.'
                    : 'Your account is on hold. Please contact your school.',
            ]);
        }

        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended($this->dashboardFor($user->role));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    /** Pick the right column based on the identifier shape. */
    public static function detectField(string $value): string
    {
        $value = trim($value);
        if (filter_var($value, FILTER_VALIDATE_EMAIL)) {
            return 'email';
        }
        // Phone: starts with optional +, otherwise digits/spaces/dashes/parens, must contain at least 7 digits.
        $digits = preg_replace('/\D/', '', $value);
        if (preg_match('/^\+?[0-9\s\-()]+$/', $value) && strlen($digits) >= 7) {
            return 'phone';
        }
        return 'username';
    }

    protected function dashboardFor(?Role $role): string
    {
        return match ($role) {
            Role::Student => route('student.home'),
            Role::Teacher => route('teacher.home'),
            Role::Parent => route('parent.home'),
            Role::Admin => route('admin.home'),
            Role::SuperAdmin => route('super.home'),
            Role::WebAdmin => route('cms.dashboard'),
            Role::ContentManager => route('cms.images.index'),
            default => route('login'),
        };
    }
}
