<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3b
class CardPayment implements PaymentMethod {
    public function __construct(private string $cardNumber){
        $digitsOnly = preg_replace('/\D/','', $this->cardNumber) ?? '';
        if(strlen($digitsOnly) < 4){
            throw new \InvalidArgumentException("Card number must have at least 4 digits");
        }
    }
    public function getName(): string{
        $digitsOnly = preg_replace('/\D/','', $this->cardNumber) ?? '';
        $last4 = substr($digitsOnly,-4);

        return "Card ending in {$last4}";
    }
    public function getFee(float $amount):float{
        return round($amount*0.025,2);
    }
}