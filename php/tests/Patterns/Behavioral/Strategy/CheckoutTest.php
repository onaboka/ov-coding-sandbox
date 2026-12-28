<?php

declare(strict_types=1);

namespace Sandbox\Tests\Patterns\Behavioral\Strategy;

use InvalidArgumentException;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use Sandbox\Patterns\Behavioral\Strategy\CardPayment;
use Sandbox\Patterns\Behavioral\Strategy\Checkout;
use Sandbox\Patterns\Behavioral\Strategy\PayPalPayment;

final class CheckoutTest extends TestCase
{
    public function testPaysWithCard(): void
    {
        $checkout = new Checkout(new CardPayment('4242'));

        self::assertSame('Paid 2500 cents with card ending in 4242', $checkout->pay(2500));
    }

    public function testPaysWithPayPal(): void
    {
        $checkout = new Checkout(new PayPalPayment('user@example.com'));

        self::assertSame('Paid 2500 cents with PayPal account user@example.com', $checkout->pay(2500));
    }

    public function testSwitchesPaymentStrategy(): void
    {
        $checkout = new Checkout(new CardPayment('4242'));
        self::assertSame('Paid 1000 cents with card ending in 4242', $checkout->pay(1000));

        $checkout->setPaymentStrategy(new PayPalPayment('user@example.com'));
        self::assertSame('Paid 1000 cents with PayPal account user@example.com', $checkout->pay(1000));
    }

    public function testAcceptsSmallestAmount(): void
    {
        $checkout = new Checkout(new CardPayment('4242'));

        self::assertSame('Paid 1 cents with card ending in 4242', $checkout->pay(1));
    }

    #[DataProvider('invalidAmounts')]
    public function testRejectsInvalidAmount(int $amountInCents): void
    {
        $checkout = new Checkout(new CardPayment('4242'));

        $this->expectException(InvalidArgumentException::class);

        $checkout->pay($amountInCents);
    }

    /** @return array<string, array{int}> */
    public static function invalidAmounts(): array
    {
        return [
            'zero' => [0],
            'negative' => [-1],
        ];
    }
}
