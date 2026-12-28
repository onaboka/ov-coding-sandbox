<?php

declare(strict_types=1);

namespace Sandbox\Patterns\Behavioral\Strategy;

final readonly class CardPayment implements PaymentStrategy
{
    public function __construct(private string $lastFourDigits)
    {
    }

    public function pay(int $amountInCents): string
    {
        return "Paid {$amountInCents} cents with card ending in {$this->lastFourDigits}";
    }
}
