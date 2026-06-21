<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Services\Billing\BillingManager;
use App\Services\InvoiceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public function __construct(
        protected BillingManager $manager,
        protected InvoiceService $invoices,
    ) {}

    /** Show the checkout page for a subscription. */
    public function show(Request $request, Subscription $subscription)
    {
        $this->guard($subscription);

        $cycle = in_array($request->string('cycle')->toString(), ['monthly', 'yearly'], true)
            ? $request->string('cycle')->toString()
            : ($subscription->meta['cycle'] ?? 'monthly');

        $plan = $this->planFor($subscription);
        if (! $plan) {
            return redirect()->route('pricing')->withErrors(['plan' => 'No plan selected — please pick one from pricing.']);
        }

        $amountPaise = $plan->pricePaiseFor($cycle);
        $taxPaise    = (int) round($amountPaise * InvoiceService::TAX_RATE_BPS / 10000);
        $totalPaise  = $amountPaise + $taxPaise;

        $gateway = $this->manager->gateway('razorpay');

        return view('billing.checkout-individual', [
            'subscription' => $subscription,
            'plan'         => $plan,
            'cycle'        => $cycle,
            'amount_paise' => $amountPaise,
            'tax_paise'    => $taxPaise,
            'total_paise'  => $totalPaise,
            'tax_rate_pct' => InvoiceService::TAX_RATE_BPS / 100,
            'gateway'      => $gateway,
            'demo_mode'    => ! $gateway->isConfigured(),
        ]);
    }

    /**
     * Complete the payment. In demo mode (no Razorpay keys) we simulate a
     * successful charge so the rest of the flow (invoice + email) is testable.
     * With real keys present, this would be the route called from the
     * Razorpay JS handler after `payment.captured`.
     */
    public function complete(Request $request, Subscription $subscription)
    {
        $this->guard($subscription);

        $data = $request->validate([
            'cycle' => ['required', Rule::in(['monthly', 'yearly'])],
            // These three are sent by the Razorpay JS handler. Optional in demo mode.
            'razorpay_payment_id' => ['nullable', 'string'],
            'razorpay_order_id'   => ['nullable', 'string'],
            'razorpay_signature'  => ['nullable', 'string'],
        ]);

        $plan = $this->planFor($subscription);
        abort_if(! $plan, 422, 'No plan attached to this subscription.');

        /** @var User $user */
        $user = Auth::user();

        // Activate the subscription.
        $periodEnd = $data['cycle'] === 'yearly' ? now()->addYear() : now()->addMonth();
        $subscription->forceFill([
            'plan' => $plan->key,
            'status' => 'active',
            'trial_ends_at' => null,
            'current_period_start' => now()->toDateString(),
            'current_period_end' => $periodEnd->toDateString(),
            'meta' => array_merge((array) $subscription->meta, [
                'cycle' => $data['cycle'],
                'gateway' => 'razorpay',
                'razorpay_payment_id' => $data['razorpay_payment_id'] ?? null,
                'razorpay_order_id' => $data['razorpay_order_id'] ?? null,
                'paid_via' => $request->boolean('demo', true) ? 'demo' : 'razorpay_handler',
            ]),
        ])->save();

        // Issue + pay invoice (generates PDF + emails it).
        $invoice = $this->invoices->issue($subscription, $plan, $data['cycle'], $user);
        $invoice = $this->invoices->markPaid($invoice);

        return redirect()->route('checkout.success', $invoice)
            ->with('status', "Payment successful · Invoice {$invoice->number} emailed.");
    }

    public function success(Invoice $invoice)
    {
        $this->guardInvoice($invoice);
        return view('billing.thank-you', compact('invoice'));
    }

    public function downloadInvoice(Invoice $invoice)
    {
        $this->guardInvoice($invoice);
        $abs = $invoice->pdf_path
            ? \Illuminate\Support\Facades\Storage::disk('public')->path($invoice->pdf_path)
            : null;
        abort_unless($abs && is_file($abs), 404, 'Invoice not generated yet.');
        return response()->download($abs, $invoice->number.'.pdf');
    }

    /* ------------------------------------------------------------------ */

    protected function planFor(Subscription $subscription): ?Plan
    {
        $key = $subscription->meta['selected_plan'] ?? $subscription->plan;
        if (! $key || $key === 'trial') return null;
        return Plan::where('key', $key)->first();
    }

    protected function guard(Subscription $subscription): void
    {
        if ($subscription->subscribable_type !== User::class || $subscription->subscribable_id !== Auth::id()) {
            abort(403, 'Not your subscription.');
        }
    }

    protected function guardInvoice(Invoice $invoice): void
    {
        if ($invoice->user_id && $invoice->user_id !== Auth::id()) abort(403);
    }
}
