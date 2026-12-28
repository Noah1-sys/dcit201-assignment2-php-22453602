<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 3: Polymorphism
*/

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return "Cash";
    }
    public function getFee(float $amount): float
    {
        return 0.0;
    }
}
