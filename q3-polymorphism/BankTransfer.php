<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3d
class BankTransfer implements PaymentMethod {
    public function __construct(private readonly string $bankName){
        if(trim($this->bankName) === ''){
            throw new \InvalidArgumentException('Bank name cannot be empty');
        }
    }
    public function getName(): string{
        return "Bank Transfer ({$this->bankName})";
    }
    public function getFee(float $amount): float{
        return 3.50;
    }
}
