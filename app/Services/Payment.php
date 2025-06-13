<?php

namespace App\Services;

class Payment
{
    /**
     * Simula um pagamento com Visa.
     */
    public static function payWithVisa(string $cardNumber, string $cvc): bool
    {
        // Simulação: 10% de chance de falhar
        if (!preg_match('/^\d{16}$/', $cardNumber) || !preg_match('/^\d{3}$/', $cvc)) {
            return false;
        }

        return rand(1, 10) > 1; // 90% de sucesso
    }

    /**
     * Simula um pagamento com PayPal.
     */
    public static function payWithPayPal(string $email): bool
    {
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        return rand(1, 10) > 1; // 90% de sucesso
    }

    /**
     * Simula um pagamento com MB WAY.
     */
    public static function payWithMBway(string $phoneNumber): bool
    {
        if (!preg_match('/^9\d{8}$/', $phoneNumber)) {
            return false;
        }

        return rand(1, 10) > 1; // 90% de sucesso
    }
}
