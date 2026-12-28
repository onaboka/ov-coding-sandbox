package com.example.sandbox.patterns.behavioral.strategy;

public record PayPalPayment(String email) implements PaymentStrategy {
    @Override
    public String pay(int amountInCents) {
        return "Paid " + amountInCents + " cents with PayPal account " + email;
    }
}
