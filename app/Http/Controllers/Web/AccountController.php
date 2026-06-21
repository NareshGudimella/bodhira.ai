<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\FileUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Shared account settings for every authenticated role (parent, teacher,
 * admin, super). Renders the same premium Settings experience the student
 * dashboard uses, inside the role's own layout.
 */
class AccountController extends Controller
{
    public function __construct(protected FileUploadService $uploads) {}

    /** Map the current user's role to its Blade layout. */
    protected function layoutFor(): string
    {
        return match (Auth::user()?->role?->value) {
            'parent'      => 'layouts.parent',
            'teacher'     => 'layouts.teacher',
            'admin'       => 'layouts.admin',
            'super_admin' => 'layouts.super',
            default       => 'layouts.parent',
        };
    }

    public function settings()
    {
        return view('account.settings', [
            'layout'  => $this->layoutFor(),
            'locales' => config('app.supported_locales', ['en' => 'English']),
            'current' => app()->getLocale(),
        ]);
    }

    public function profileUpdate(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'   => ['required', 'string', 'max:255'],
            'phone'  => ['nullable', 'string', 'max:30'],
            'dob'    => ['nullable', 'date', 'before:today'],
            'gender' => ['nullable', 'in:male,female,other'],
            'avatar' => ['nullable', 'image', 'max:4096'],
        ]);

        if ($request->hasFile('avatar')) {
            $old = $user->avatar;
            $data['avatar'] = $this->uploads->storeCloud($request->file('avatar'), 'image');
            $this->uploads->deleteCloud($old);
        } else {
            unset($data['avatar']);
        }

        $user->update($data);

        return back()->with('status', __('Profile updated successfully.'));
    }

    public function passwordUpdate(Request $request)
    {
        $request->validate([
            'current_password' => ['required', 'current_password'],
            'password'         => ['required', 'confirmed', 'min:8', 'different:current_password'],
        ]);

        Auth::user()->update(['password' => $request->password]);

        return back()->with('status', __('Password changed successfully.'));
    }
}
