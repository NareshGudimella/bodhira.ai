<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Gates student-facing routes behind an active subscription.
 *
 * Rules:
 *  - B2B students (have school_id): use the school's `plan_expires_at`.
 *  - B2C students (have syllabus_id, no school): use their own Subscription row.
 *  - Anyone whose access has lapsed → redirect to /paywall (web) or 402 (API).
 */
class EnsureActiveSubscription
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var User|null $user */
        $user = $request->user();
        if (! $user) {
            return $next($request);
        }

        // Super admin / school admin / teacher / parent → not subject to paywall.
        if (! $user->isStudent()) {
            return $next($request);
        }

        if ($this->hasAccess($user)) {
            return $next($request);
        }

        if ($request->expectsJson() || $request->is('api/*')) {
            return response()->json([
                'success' => false,
                'message' => 'Your subscription is not active. Please complete checkout to continue.',
                'code'    => 'subscription_inactive',
            ], 402);
        }

        return redirect()->route('paywall');
    }

    protected function hasAccess(User $user): bool
    {
        if ($user->school_id) {
            // B2B path — gate on the school's plan window.
            $school = $user->school;
            if (! $school) return false;
            if ($school->status !== 'active') return false;
            if ($school->plan === 'free') return true;
            // No expiry set on a paid plan = perpetual (e.g. annual contract without auto-renew).
            // Set an expiry to enforce a cutoff.
            if (! $school->plan_expires_at) return true;
            return $school->plan_expires_at->isFuture();
        }

        // B2C — own subscription row
        $sub = $user->subscription()->latest()->first();
        return $sub?->isActive() ?? false;
    }
}
