package com.example.sandbox.patterns.behavioral.strategy;

import static org.junit.jupiter.api.Assertions.assertEquals;
import static org.junit.jupiter.api.Assertions.assertThrows;

import org.junit.jupiter.api.Test;
import org.junit.jupiter.params.ParameterizedTest;
import org.junit.jupiter.params.provider.ValueSource;

class CheckoutTest {
    @Test
    void paysWithCard() {
        Checkout checkout = new Checkout(new CardPayment("4242"));

        assertEquals("Paid 2500 cents with card ending in 4242", checkout.pay(2500));
    }

    @Test
    void paysWithPayPal() {
        Checkout checkout = new Checkout(new PayPalPayment("user@example.com"));

        assertEquals("Paid 2500 cents with PayPal account user@example.com", checkout.pay(2500));
    }

    @Test
    void switchesPaymentStrategy() {
        Checkout checkout = new Checkout(new CardPayment("4242"));
        assertEquals("Paid 1000 cents with card ending in 4242", checkout.pay(1000));

        checkout.setPaymentStrategy(new PayPalPayment("user@example.com"));
        assertEquals("Paid 1000 cents with PayPal account user@example.com", checkout.pay(1000));
    }

    @Test
    void acceptsSmallestAmount() {
        Checkout checkout = new Checkout(new CardPayment("4242"));

        assertEquals("Paid 1 cents with card ending in 4242", checkout.pay(1));
    }

    @ParameterizedTest
    @ValueSource(ints = {0, -1})
    void rejectsInvalidAmount(int amountInCents) {
        Checkout checkout = new Checkout(new CardPayment("4242"));

        assertThrows(IllegalArgumentException.class, () -> checkout.pay(amountInCents));
    }
}
