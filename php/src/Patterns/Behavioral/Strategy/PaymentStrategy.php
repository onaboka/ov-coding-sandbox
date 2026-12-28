<?php

declare(strict_types=1);

namespace Sandbox\Patterns\Behavioral\Strategy;

interface PaymentStrategy
{
    public function pay(int $amountInCents): string;
}
