package com.example.sandbox.patterns.behavioral.strategy;

public record CardPayment(String lastFourDigits) implements PaymentStrategy {
    @Override
    public String pay(int amountInCents) {
        return "Paid " + amountInCents + " cents with card ending in " + lastFourDigits;
    }
}
