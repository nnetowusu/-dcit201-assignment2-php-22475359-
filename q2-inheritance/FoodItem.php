<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3
class FoodItem extends Product {
public function __construct(string $name, float $price, string $sku,private string $expiryDate)
{
    parent::__construct($name, $price, $sku);
}

public function isExpired(string $today):bool{
    return $this->expiryDate < $today;
}

public function getSummary():string{
    return parent::getSummary(). " | Expires: ".$this->expiryDate;
    }
}