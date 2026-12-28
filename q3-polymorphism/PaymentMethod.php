<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 3: Polymorphism
*/

interface PaymentMethod
{
    public function getName(): string;
    public function getFee(float $amount): float;
}
