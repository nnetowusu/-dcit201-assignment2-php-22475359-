<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 4
class ElectronicItem extends Product {
public function __construct(string $name,float $price,string $sku,protected int $warrantyMonths){
    parent::__construct($name,$price,$sku);
}


public function getSummary():string{
    return parent::getSummary(). " | Warranty: {$this->warrantyMonths} months";
}
}