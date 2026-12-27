<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 1
declare(strict_types=1);
class Product{
    public function __construct(protected string $name, protected float $price,private string $sku){
        if($price < 0){
            return new \InvalidArgumentException("Price cannot be negative.");
        }
    }

    final public function getSku(): string{
        return $this->sku;
    }

    final public function getPrice(): float{
        return $this->price;
    }
    public function getSummary():string{
        return sprintf('%s (%s) - GHS %.2f', $this->name, $this->sku, $this->price);
    }
// Sub-question 2
    public function applyDiscount(float $percent): void{
        if($percent < 0){
            throw new \InvalidArgumentException("Discount cannot be negative.");
        }
        $this->price -= $this->price * ($percent/100);
    }
}

