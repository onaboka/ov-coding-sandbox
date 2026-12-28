<?php

declare(strict_types=1);

namespace Sandbox\Patterns\Behavioral\Strategy;

final readonly class PayPalPayment implements PaymentStrategy
{
    public function __construct(private string $email)
    {
    }

    public function pay(int $amountInCents): string
    {
        return "Paid {$amountInCents} cents with PayPal account {$this->email}";
    }
}
