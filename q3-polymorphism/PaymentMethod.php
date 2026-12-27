<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 2
declare(strict_types=1);

interface PaymentMethod{
    public function getName(): string;
    public function getFee(float $amount): float;
}


