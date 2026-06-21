<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Billing\BillingManager;
use App\Services\SuperAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaywallController extends Controller
{
    public function __construct(protected BillingManager $manager) {}

    public function show()
    {
        /** @var User|null $user */
        $user = Auth::user();
        $sub = $user ? $user->subscription()->latest()->first() : null;

        return view('billing.paywall', [
            'user' => $user,
            'sub' => $sub,
            'plans' => SuperAdminService::INDIVIDUAL_PLANS,
        ]);
    }

    public function checkout(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(SuperAdminService::INDIVIDUAL_PLANS))],
            'cycle' => ['required', Rule::in(['monthly', 'yearly'])],
        ]);

        /** @var User $user */
        $user = Auth::user();
        $plan = SuperAdminService::INDIVIDUAL_PLANS[$data['plan']];
        $gateway = $this->manager->gateway();

        // Demo mode (no gateway keys) → activate immediately so the flow is testable.
        // With real keys this controller would create a checkout session and the
        // webhook would activate the subscription on payment.captured.
        $periodEnd = $data['cycle'] === 'yearly' ? now()->addYear() : now()->addMonth();

        Subscription::create([
            'subscribable_type'    => \App\Models\User::class,
            'subscribable_id'      => $user->id,
            'plan'                 => $data['plan'],
            'status'               => 'active',
            'trial_ends_at'        => null,
            'current_period_start' => now()->toDateString(),
            'current_period_end'   => $periodEnd->toDateString(),
            'meta'                 => [
                'cycle' => $data['cycle'],
                'demo'  => ! $gateway->isConfigured(),
                'gateway' => $gateway->name(),
                'amount_paise' => (int) $plan[$data['cycle']] * 100,
            ],
        ]);

        $msg = "✅ {$plan['name']} ({$data['cycle']}) active.";
        if (! $gateway->isConfigured()) {
            $msg .= ' (Demo mode — set RAZORPAY_KEY_ID / STRIPE_SECRET in .env for real payments.)';
        }
        return redirect()->route('student.home')->with('status', $msg);
    }
}
