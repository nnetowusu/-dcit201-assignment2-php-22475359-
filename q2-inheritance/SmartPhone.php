<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 5
class SmartPhone extends ElectronicItem
{
    public function __construct(string $name, float $price, string $sku, protected int $warrantyMonths, private float $storageCapacity)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }
    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage Capacity: {$this->storageCapacity} GB";
    }
}