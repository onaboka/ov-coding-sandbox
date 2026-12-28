<?php

declare(strict_types=1);

namespace Sandbox\Patterns\Behavioral\Strategy;

use InvalidArgumentException;

final class Checkout
{
    public function __construct(private PaymentStrategy $paymentStrategy)
    {
    }

    public function setPaymentStrategy(PaymentStrategy $paymentStrategy): void
    {
        $this->paymentStrategy = $paymentStrategy;
    }

    public function pay(int $amountInCents): string
    {
        if ($amountInCents <= 0) {
            throw new InvalidArgumentException('Amount must be greater than zero.');
        }

        return $this->paymentStrategy->pay($amountInCents);
    }
}
