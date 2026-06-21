<?php

namespace App\Http\Controllers\Api\V1;

use App\Enums\Role;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends ApiController
{
    public function register(Request $request): JsonResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'role' => ['required', Rule::in([Role::Student->value, Role::Teacher->value, Role::Parent->value])],
            'grade' => ['nullable', 'string', 'max:10'],
            'school_code' => ['nullable', 'string', 'exists:schools,code'],
        ]);

        $schoolId = null;
        if (! empty($data['school_code'])) {
            $schoolId = \App\Models\School::where('code', $data['school_code'])->value('id');
        }

        $user = User::create([
            'school_id' => $schoolId,
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password' => $data['password'],
            'role' => $data['role'],
            'grade' => $data['grade'] ?? null,
            'status' => 'active',
        ])->load('school');

        $token = $user->createToken('api', $this->abilitiesFor($user->role))->plainTextToken;

        return $this->ok([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Account created.', 201);
    }

    public function login(Request $request): JsonResponse
    {
        $data = $request->validate([
            'identifier' => ['required', 'string'],
            'password' => ['required', 'string'],
            'device' => ['nullable', 'string', 'max:60'],
        ]);

        $field = \App\Http\Controllers\Web\AuthController::detectField($data['identifier']);

        $user = User::with('school')->where($field, $data['identifier'])->first();

        if (! $user || ! $user->password || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'identifier' => 'These credentials do not match our records.',
            ]);
        }

        if ($user->status !== 'active') {
            return $this->fail('Your account is not active. Contact support.', 403, null, 'account_inactive');
        }

        $user->forceFill(['last_login_at' => now()])->save();

        $token = $user->createToken($data['device'] ?? 'api', $this->abilitiesFor($user->role))->plainTextToken;

        return $this->ok([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Logged in.');
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
        ]);

        $otp = (string) random_int(100000, 999999);

        $user = User::firstOrNew(['phone' => $data['phone']]);
        if (! $user->exists) {
            $user->name = 'Guest '.Str::random(4);
            $user->role = Role::Student;
            $user->status = 'pending';
        }
        $user->otp = Hash::make($otp);
        $user->otp_expires_at = now()->addMinutes(10);
        $user->save();

        $payload = ['phone' => $user->phone];
        if (app()->environment('local')) {
            $payload['otp'] = $otp;
        }

        return $this->ok($payload, 'OTP sent.');
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $data = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'otp' => ['required', 'string', 'min:4', 'max:10'],
            'device' => ['nullable', 'string', 'max:60'],
        ]);

        $user = User::with('school')->where('phone', $data['phone'])->first();

        if (! $user || ! $user->otp || ! $user->otp_expires_at || $user->otp_expires_at->isPast()) {
            return $this->fail('OTP expired or not requested.', 422, null, 'otp_expired');
        }

        if (! Hash::check($data['otp'], $user->otp)) {
            return $this->fail('Invalid OTP.', 422, null, 'otp_invalid');
        }

        $user->forceFill([
            'otp' => null,
            'otp_expires_at' => null,
            'phone_verified_at' => now(),
            'status' => $user->status === 'pending' ? 'active' : $user->status,
            'last_login_at' => now(),
        ])->save();

        $token = $user->createToken($data['device'] ?? 'api', $this->abilitiesFor($user->role))->plainTextToken;

        return $this->ok([
            'user' => new UserResource($user),
            'token' => $token,
            'token_type' => 'Bearer',
        ], 'Phone verified.');
    }

    public function me(Request $request): JsonResponse
    {
        $user = $request->user()->load('school');

        return $this->ok(new UserResource($user));
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()?->currentAccessToken()?->delete();

        return $this->ok(null, 'Logged out.');
    }

    public function logoutAll(Request $request): JsonResponse
    {
        $request->user()?->tokens()->delete();

        return $this->ok(null, 'All sessions cleared.');
    }

    protected function abilitiesFor(Role $role): array
    {
        return match ($role) {
            Role::Student => ['role:student'],
            Role::Teacher => ['role:teacher'],
            Role::Parent => ['role:parent'],
            Role::Admin => ['role:admin'],
            Role::SuperAdmin => ['role:super_admin', '*'],
        };
    }
}
