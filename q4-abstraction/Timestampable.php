<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 4: Abstraction
*/

trait Timestampable
{
    public function stamp(string $date): string
    {
        return "Generated on " . $date;
    }
}
