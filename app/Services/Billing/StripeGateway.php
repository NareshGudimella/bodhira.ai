<?php

namespace App\Services\Billing;

use App\Models\Payment;
use App\Models\School;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class StripeGateway implements BillingGateway
{
    public function name(): string { return 'stripe'; }

    public function isConfigured(): bool
    {
        return (string) env('STRIPE_SECRET') !== '';
    }

    public function createCheckout(School $school, string $plan, int $amountPaise, string $currency = 'INR'): array
    {
        $payment = Payment::create([
            'school_id' => $school->id,
            'gateway' => 'stripe',
            'plan' => $plan,
            'amount_paise' => $amountPaise,
            'currency' => $currency,
            'status' => 'pending',
        ]);

        if (! $this->isConfigured()) {
            $payment->gateway_order_id = 'demo_'.Str::random(12);
            $payment->save();
            return [
                'gateway' => 'stripe',
                'demo' => true,
                'payment_id' => $payment->id,
                'session_id' => $payment->gateway_order_id,
                'amount_paise' => $amountPaise,
                'currency' => $currency,
            ];
        }

        $resp = Http::asForm()
            ->withToken(env('STRIPE_SECRET'))
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'line_items[0][price_data][currency]' => strtolower($currency),
                'line_items[0][price_data][product_data][name]' => "Bodhira {$plan} plan",
                'line_items[0][price_data][unit_amount]' => $amountPaise,
                'line_items[0][quantity]' => 1,
                'success_url' => route('billing.success').'?payment_id='.$payment->id,
                'cancel_url' => route('billing.cancel').'?payment_id='.$payment->id,
                'metadata[school_id]' => (string) $school->id,
                'metadata[plan]' => $plan,
                'metadata[payment_id]' => (string) $payment->id,
            ]);

        if (! $resp->successful()) {
            throw new RuntimeException('Stripe session create failed: '.$resp->body());
        }

        $session = $resp->json();
        $payment->gateway_order_id = $session['id'];
        $payment->save();

        return [
            'gateway' => 'stripe',
            'payment_id' => $payment->id,
            'session_id' => $session['id'],
            'checkout_url' => $session['url'] ?? null,
            'amount_paise' => $amountPaise,
            'currency' => $currency,
        ];
    }

    public function verifyWebhook(string $payload, string $signature): array
    {
        $secret = (string) env('STRIPE_WEBHOOK_SECRET');
        if ($secret === '') {
            throw new RuntimeException('STRIPE_WEBHOOK_SECRET not set');
        }
        // Stripe signature format: t=...,v1=...
        $parts = [];
        foreach (explode(',', $signature) as $kv) {
            [$k, $v] = explode('=', trim($kv), 2) + [null, null];
            if ($k && $v) $parts[$k] = $v;
        }
        $timestamp = $parts['t'] ?? null;
        $v1 = $parts['v1'] ?? null;
        if (! $timestamp || ! $v1) {
            throw new RuntimeException('Malformed Stripe-Signature');
        }
        if (abs(time() - (int) $timestamp) > 300) {
            throw new RuntimeException('Stripe webhook timestamp drift');
        }
        $signed = $timestamp.'.'.$payload;
        $expected = hash_hmac('sha256', $signed, $secret);
        if (! hash_equals($expected, $v1)) {
            throw new RuntimeException('Invalid Stripe signature');
        }
        return json_decode($payload, true) ?: [];
    }

    public function applyEvent(array $event): ?Payment
    {
        $obj = $event['data']['object'] ?? [];
        $sessionId = $obj['id'] ?? null;
        if (! $sessionId) return null;

        if (($event['type'] ?? '') === 'checkout.session.completed') {
            $payment = Payment::where('gateway_order_id', $sessionId)->first();
            if (! $payment) return null;

            $payment->gateway_payment_id = $obj['payment_intent'] ?? null;
            $payment->status = 'paid';
            $payment->period_start = now()->toDateString();
            $payment->period_end = now()->addDays(30)->toDateString();
            $payment->meta = $event;
            $payment->save();

            $payment->school?->update([
                'plan' => $payment->plan,
                'plan_expires_at' => $payment->period_end,
                'status' => 'active',
            ]);
            return $payment;
        }

        return null;
    }
}
