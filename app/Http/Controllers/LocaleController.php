<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LocaleController extends Controller
{
    /**
     * Switch the application language. Persists to the session and, when
     * signed in, to the user's profile so the choice survives logout.
     */
    public function __invoke(Request $request, string $locale)
    {
        $supported = array_keys(config('app.supported_locales', ['en' => 'English']));

        abort_unless(in_array($locale, $supported, true), 404);

        $request->session()->put('locale', $locale);

        if ($user = Auth::user()) {
            $user->forceFill(['locale' => $locale])->save();
        }

        return redirect()->back()->with('status', __('Language updated.'));
    }
}
