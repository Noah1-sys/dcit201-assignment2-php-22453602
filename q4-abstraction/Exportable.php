<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 4: Abstraction
*/

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
