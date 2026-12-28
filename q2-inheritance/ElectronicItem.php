<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 2: Inheritance
*/

require_once 'Product.php';

class ElectronicItem extends Product
{
    protected int $warrantyMonths;
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths
    ) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }
    public function getSummary(): string
    {
        return parent::getSummary() .
            " | Warranty: " . $this->warrantyMonths . " months";
    }
}
