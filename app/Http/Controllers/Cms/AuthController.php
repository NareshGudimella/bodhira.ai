<?php

namespace App\Http\Controllers\Cms;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Controllers\Web\AuthController as WebAuth;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

/**
 * Dedicated login for the web/CMS admin panel — separate from the public
 * sign-in page. Only CMS roles (super admin, web admin, content manager) may
 * authenticate here; everyone else is bounced with a clear message.
 */
class AuthController extends Controller
{
    /** Roles permitted into the admin studio. */
    protected const ALLOWED = [Role::SuperAdmin, Role::WebAdmin, Role::ContentManager];

    public function show()
    {
        if (Auth::check() && in_array(Auth::user()->role, self::ALLOWED, true)) {
            return redirect($this->home(Auth::user()->role));
        }

        return view('cms.auth.login');
    }

    public function login(Request $request)
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['nullable', 'boolean'],
        ]);

        $field = WebAuth::detectField($data['identifier']);

        if (! Auth::attempt([$field => $data['identifier'], 'password' => $data['password']], (bool) ($data['remember'] ?? false))) {
            throw ValidationException::withMessages([
                'identifier' => 'These credentials do not match our records.',
            ]);
        }

        // Only CMS roles may use this panel.
        if (! in_array(Auth::user()->role, self::ALLOWED, true)) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'identifier' => 'This account does not have access to the admin panel.',
            ]);
        }

        $request->session()->regenerate();
        /** @var User $user */
        $user = Auth::user();
        $user->forceFill(['last_login_at' => now()])->save();

        return redirect()->intended($this->home($user->role));
    }

    protected function home(?Role $role): string
    {
        return $role === Role::ContentManager
            ? route('cms.images.index')
            : route('cms.dashboard');
    }
}
