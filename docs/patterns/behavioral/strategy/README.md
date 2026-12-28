# Strategy

Strategy puts different ways of doing the same job into separate classes, so you can swap them.

## Problem

A checkout supports several payment types. If all the payment code is in one class,
that class fills up with `if` statements. Each new payment type means changing it again.

## Solution

Move each payment type into its own class. All these classes share one interface.

| Class | Role |
| --- | --- |
| `PaymentStrategy` | The interface that every payment type implements |
| `CardPayment` | Pays with a card |
| `PayPalPayment` | Pays with PayPal |
| `Checkout` | Checks the amount and passes the payment to the current strategy |

`Checkout` only knows the interface. You can change the payment type while the program runs:

```php
$checkout = new Checkout(new CardPayment('4242'));
$checkout->pay(2500); // Paid 2500 cents with card ending in 4242

$checkout->setPaymentStrategy(new PayPalPayment('user@example.com'));
$checkout->pay(2500); // Paid 2500 cents with PayPal account user@example.com
```

The example does not make real payments. It only returns a text result.

## When to use it

- You have several ways to do the same job.
- You need to choose or change the way while the program runs.
- You want to test each way separately.

## When not to use it

- You have only one way to do the job, and you do not expect more.
- The differences are very small. A simple `if` or a function is easier to read.

## Code

- PHP: [code](../../../../php/src/Patterns/Behavioral/Strategy/), [tests](../../../../php/tests/Patterns/Behavioral/Strategy/)
- Java: [code](../../../../java/src/main/java/com/example/sandbox/patterns/behavioral/strategy/), [tests](../../../../java/src/test/java/com/example/sandbox/patterns/behavioral/strategy/)
