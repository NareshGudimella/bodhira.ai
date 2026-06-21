<?php

namespace App\Services\Billing;

use App\Models\Payment;
use App\Models\School;

interface BillingGateway
{
    public function name(): string;

    /** Whether this gateway is fully configured (keys set). */
    public function isConfigured(): bool;

    /**
     * Create a pending Payment row + the gateway-side order.
     * Returns the data the frontend needs to launch checkout.
     */
    public function createCheckout(School $school, string $plan, int $amountPaise, string $currency = 'INR'): array;

    /**
     * Verify an inbound webhook payload + signature. Returns the event data on success.
     */
    public function verifyWebhook(string $payload, string $signature): array;

    /** Apply an event to the matching Payment row + School plan. */
    public function applyEvent(array $event): ?Payment;
}
