<?php

namespace App\Http\Controllers\Web;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\Syllabus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class RegisterController extends Controller
{
    public function show(Request $request)
    {
        $syllabi = Syllabus::where('is_active', true)
            ->orderBy('sort_order')->orderBy('board')->orderBy('grade')
            ->get(['id', 'board', 'grade', 'name'])
            ->groupBy('board');

        $plan = $this->resolvePlan($request->string('plan')->toString());
        $cycle = in_array($request->string('cycle')->toString(), ['monthly', 'yearly'], true)
            ? $request->string('cycle')->toString()
            : 'monthly';

        return view('auth.register-student', compact('syllabi', 'plan', 'cycle'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:120'],
            'email'       => ['required', 'email', 'max:160', 'unique:users,email'],
            'phone'       => ['nullable', 'string', 'max:20', 'unique:users,phone'],
            'password'    => ['required', 'string', 'min:6', 'confirmed'],
            'syllabus_id' => ['required', 'exists:syllabi,id'],
            'plan_key'    => ['nullable', 'string', 'exists:plans,key'],
            'cycle'       => ['nullable', Rule::in(['monthly', 'yearly'])],
            'accept'      => ['accepted'],
        ]);

        $syllabus = Syllabus::findOrFail($data['syllabus_id']);
        $plan = $this->resolvePlan($data['plan_key'] ?? null);
        $cycle = $data['cycle'] ?? 'monthly';

        $user = User::create([
            'name'         => $data['name'],
            'email'        => $data['email'],
            'phone'        => $data['phone'] ?? null,
            'password'     => $data['password'],
            'role'         => Role::Student,
            'school_id'    => null,
            'syllabus_id'  => $syllabus->id,
            'grade'        => $syllabus->grade,
            'status'       => 'active',
        ]);

        $trialDays = $plan?->trial_days ?? 7;
        $sub = Subscription::create([
            'subscribable_type' => User::class,
            'subscribable_id'   => $user->id,
            'plan'              => $plan?->key ?? 'trial',
            'status'            => 'trialing',
            'trial_ends_at'     => now()->addDays($trialDays),
            'meta'              => ['cycle' => $cycle, 'selected_plan' => $plan?->key],
        ]);

        Auth::login($user);

        // If they picked a paid plan, take them to checkout. Otherwise, straight to dashboard.
        if ($plan && ($plan->monthly_price > 0 || $plan->yearly_price > 0)) {
            return redirect()->route('checkout.show', ['subscription' => $sub, 'cycle' => $cycle])
                ->with('status', "Welcome to Bodhira! Your {$trialDays}-day free trial has started.");
        }

        return redirect()->route('student.home')
            ->with('status', "Welcome to Bodhira! Your {$trialDays}-day free trial has started.");
    }

    /** Look up a plan by key. Returns null when key is empty or missing. */
    protected function resolvePlan(?string $key): ?Plan
    {
        if (! $key) return null;
        return Plan::where('key', $key)->where('audience', 'individual')->where('is_active', true)->first();
    }
}
