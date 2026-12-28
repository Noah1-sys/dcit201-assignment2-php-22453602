<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 4: Abstraction
*/

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(",", $columns) . "\n";
    }
    protected function formatRow(array $row): string
    {
        $values = array_map(
            fn($value) => '"' . str_replace('"', '""', (string)$value) . '"',
            array_values($row)
        );

        return implode(",", $values) . "\n";
    }
    protected function formatFooter(int $count): string
    {
        return "\n" . $this->stamp($this->date) . "\n"
            . "Total Records: " . $count . "\n";
    }
    public function getFileExtension(): string
    {
        return "csv";
    }
}
