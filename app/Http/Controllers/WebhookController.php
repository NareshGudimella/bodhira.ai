<?php

namespace App\Http\Controllers;

use App\Services\Billing\BillingManager;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;

class WebhookController extends Controller
{
    public function __construct(protected BillingManager $manager) {}

    public function razorpay(Request $request)
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $gateway = $this->manager->gateway('razorpay');

        try {
            $event = $gateway->verifyWebhook($payload, $signature);
            $payment = $gateway->applyEvent($event);
            Log::info('Razorpay webhook applied', ['event' => $event['event'] ?? null, 'payment_id' => $payment?->id]);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) {
            Log::warning('Razorpay webhook rejected', ['err' => $e->getMessage()]);
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }

    public function stripe(Request $request)
    {
        $payload = $request->getContent();
        $signature = (string) $request->header('Stripe-Signature', '');
        $gateway = $this->manager->gateway('stripe');

        try {
            $event = $gateway->verifyWebhook($payload, $signature);
            $payment = $gateway->applyEvent($event);
            Log::info('Stripe webhook applied', ['event' => $event['type'] ?? null, 'payment_id' => $payment?->id]);
            return response()->json(['ok' => true]);
        } catch (Throwable $e) {
            Log::warning('Stripe webhook rejected', ['err' => $e->getMessage()]);
            return response()->json(['ok' => false, 'error' => $e->getMessage()], 400);
        }
    }
}
