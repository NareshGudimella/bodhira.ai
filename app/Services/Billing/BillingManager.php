<?php

namespace App\Services\Billing;

use App\Services\SuperAdminService;
use Illuminate\Contracts\Container\Container;
use RuntimeException;

class BillingManager
{
    public function __construct(protected Container $container) {}

    public function gateway(?string $name = null): BillingGateway
    {
        $name ??= (string) (env('BILLING_GATEWAY') ?: 'razorpay');
        return match (strtolower($name)) {
            'razorpay' => $this->container->make(RazorpayGateway::class),
            'stripe' => $this->container->make(StripeGateway::class),
            default => throw new RuntimeException("Unknown billing gateway: $name"),
        };
    }

    public function priceForPlan(string $plan): int
    {
        $rupees = SuperAdminService::PLAN_PRICING[$plan] ?? 0;
        return $rupees * 100; // paise
    }
}
