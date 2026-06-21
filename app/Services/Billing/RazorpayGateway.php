<?php

namespace App\Services\Billing;

use App\Models\Payment;
use App\Models\School;
use App\Services\SuperAdminService;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class RazorpayGateway implements BillingGateway
{
    public function name(): string { return 'razorpay'; }

    public function isConfigured(): bool
    {
        return (string) env('RAZORPAY_KEY_ID') !== '' && (string) env('RAZORPAY_KEY_SECRET') !== '';
    }

    public function createCheckout(School $school, string $plan, int $amountPaise, string $currency = 'INR'): array
    {
        $payment = Payment::create([
            'school_id' => $school->id,
            'gateway' => 'razorpay',
            'plan' => $plan,
            'amount_paise' => $amountPaise,
            'currency' => $currency,
            'status' => 'pending',
        ]);

        if (! $this->isConfigured()) {
            // Demo mode — no real order created
            $payment->gateway_order_id = 'demo_'.Str::random(12);
            $payment->save();
            return [
                'gateway' => 'razorpay',
                'demo' => true,
                'payment_id' => $payment->id,
                'order_id' => $payment->gateway_order_id,
                'amount_paise' => $amountPaise,
                'currency' => $currency,
            ];
        }

        $resp = Http::withBasicAuth(env('RAZORPAY_KEY_ID'), env('RAZORPAY_KEY_SECRET'))
            ->post('https://api.razorpay.com/v1/orders', [
                'amount' => $amountPaise,
                'currency' => $currency,
                'receipt' => 'bdh-'.$payment->id,
                'notes' => [
                    'school_id' => (string) $school->id,
                    'plan' => $plan,
                    'payment_id' => (string) $payment->id,
                ],
            ]);

        if (! $resp->successful()) {
            throw new RuntimeException('Razorpay order create failed: '.$resp->body());
        }

        $order = $resp->json();
        $payment->gateway_order_id = $order['id'];
        $payment->save();

        return [
            'gateway' => 'razorpay',
            'key_id' => env('RAZORPAY_KEY_ID'),
            'payment_id' => $payment->id,
            'order_id' => $order['id'],
            'amount_paise' => $amountPaise,
            'currency' => $currency,
        ];
    }

    public function verifyWebhook(string $payload, string $signature): array
    {
        $secret = (string) env('RAZORPAY_WEBHOOK_SECRET');
        if ($secret === '') {
            throw new RuntimeException('RAZORPAY_WEBHOOK_SECRET not set');
        }
        $expected = hash_hmac('sha256', $payload, $secret);
        if (! hash_equals($expected, $signature)) {
            throw new RuntimeException('Invalid Razorpay signature');
        }
        $event = json_decode($payload, true) ?: [];
        if (empty($event['event'])) {
            throw new RuntimeException('Malformed Razorpay event');
        }
        return $event;
    }

    public function applyEvent(array $event): ?Payment
    {
        $payload = $event['payload'] ?? [];

        if (in_array($event['event'] ?? '', ['payment.captured', 'order.paid'], true)) {
            $orderId = $payload['payment']['entity']['order_id'] ?? $payload['order']['entity']['id'] ?? null;
            if (! $orderId) return null;

            $payment = Payment::where('gateway_order_id', $orderId)->first();
            if (! $payment) return null;

            $payment->gateway_payment_id = $payload['payment']['entity']['id'] ?? null;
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

        if (in_array($event['event'] ?? '', ['payment.failed'], true)) {
            $orderId = $payload['payment']['entity']['order_id'] ?? null;
            if (! $orderId) return null;
            $payment = Payment::where('gateway_order_id', $orderId)->first();
            $payment?->update(['status' => 'failed', 'meta' => $event]);
            return $payment;
        }

        return null;
    }
}
