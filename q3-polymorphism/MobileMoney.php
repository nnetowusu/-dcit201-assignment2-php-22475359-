<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3a
class MobileMoney implements PaymentMethod {
    public function __construct(private readonly Network $network, private readonly string $phone){
        if(!preg_match("/^0\d{9}$/", $this->phone)){
            throw new \InvalidArgumentException("Phone number must be 10 digits starting with 0");
        }
    }

    public function getName(): string{
        return "Mobile Money";
    }
    public function getFee(float $amount):float{
        return round($amount*0.01,2);
    }
}