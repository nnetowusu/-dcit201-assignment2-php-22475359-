<?php
declare(strict_types = 1);
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3c
class CashPayment implements PaymentMethod{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

