<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\School;
use App\Models\User;
use App\Services\Billing\BillingManager;
use App\Services\SuperAdminService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Throwable;

class BillingController extends Controller
{
    public function __construct(protected BillingManager $manager) {}

    /** Admin: see their school's billing + plan options. */
    public function adminIndex()
    {
        /** @var User $u */
        $u = Auth::user();
        $school = $u->school;
        $payments = Payment::where('school_id', $school?->id)->latest()->limit(20)->get();

        return view('billing.school', [
            'school' => $school,
            'payments' => $payments,
            'pricing' => SuperAdminService::PLAN_PRICING,
            'gateway' => $this->manager->gateway()->name(),
            'configured' => $this->manager->gateway()->isConfigured(),
        ]);
    }

    public function adminCheckout(Request $request)
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'gateway' => ['nullable', Rule::in(['razorpay', 'stripe'])],
        ]);

        /** @var User $u */
        $u = Auth::user();
        if (! $u->school) {
            return back()->withErrors(['plan' => 'Your account is not linked to a school.']);
        }

        $amount = $this->manager->priceForPlan($data['plan']);
        if ($amount === 0) {
            $u->school->update(['plan' => 'free']);
            return redirect()->route('admin.billing')->with('status', 'Switched to Free plan.');
        }

        $gateway = $this->manager->gateway($data['gateway'] ?? null);
        try {
            $payload = $gateway->createCheckout($u->school, $data['plan'], $amount);
        } catch (Throwable $e) {
            Log::error('Checkout failed', ['err' => $e->getMessage()]);
            return back()->withErrors(['plan' => 'Checkout failed: '.$e->getMessage()]);
        }

        return view('billing.checkout', compact('payload', 'gateway'));
    }

    public function success(Request $request)
    {
        return view('billing.result', ['status' => 'success', 'message' => 'Payment received — your plan will activate once verified.']);
    }

    public function cancel(Request $request)
    {
        return view('billing.result', ['status' => 'cancelled', 'message' => 'Checkout cancelled. No charge was made.']);
    }

    /** Super-admin: see ALL payments. */
    public function superIndex(Request $request)
    {
        $payments = Payment::with('school')->latest()->paginate(30);
        return view('billing.platform', compact('payments'));
    }

    /** Super-admin: manually mark a school as paid (e.g. wire transfer). */
    public function manualGrant(Request $request, School $school)
    {
        $data = $request->validate([
            'plan' => ['required', Rule::in(array_keys(SuperAdminService::PLAN_PRICING))],
            'days' => ['required', 'integer', 'min:1', 'max:730'],
            'amount_paise' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $payment = Payment::create([
            'school_id' => $school->id,
            'gateway' => 'manual',
            'plan' => $data['plan'],
            'amount_paise' => (int) $data['amount_paise'],
            'currency' => 'INR',
            'status' => 'paid',
            'period_start' => now()->toDateString(),
            'period_end' => now()->addDays((int) $data['days'])->toDateString(),
            'meta' => ['note' => $data['note'] ?? null, 'granted_by' => Auth::id()],
        ]);

        $school->update([
            'plan' => $data['plan'],
            'plan_expires_at' => $payment->period_end,
            'status' => 'active',
        ]);

        return back()->with('status', "Granted {$school->name} → {$data['plan']} for {$data['days']} days.");
    }
}
