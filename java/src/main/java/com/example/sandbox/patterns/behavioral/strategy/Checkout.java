package com.example.sandbox.patterns.behavioral.strategy;

public final class Checkout {
    private PaymentStrategy paymentStrategy;

    public Checkout(PaymentStrategy paymentStrategy) {
        this.paymentStrategy = paymentStrategy;
    }

    public void setPaymentStrategy(PaymentStrategy paymentStrategy) {
        this.paymentStrategy = paymentStrategy;
    }

    public String pay(int amountInCents) {
        if (amountInCents <= 0) {
            throw new IllegalArgumentException("Amount must be greater than zero.");
        }

        return paymentStrategy.pay(amountInCents);
    }
}
