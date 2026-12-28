<?php
declare(strict_types=1);

/*
Name: Noah Abalo
Student ID: 22453602
Question 4: Abstraction
*/

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';

function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }
    $filename = 'output/' . $basename . '.'
        . $exporter->getFileExtension();

    file_put_contents($filename, $exporter->export($rows));

    return $filename;
}
$rows = [
    [
        'Name' => 'Laptop',
        'Category' => 'Electronics',
        'Price' => 4500.00
    ],
    [
        'Name' => 'Rice',
        'Category' => 'Food',
        'Price' => 120.00
    ],
    [
        'Name' => 'Smartphone',
        'Category' => 'Electronics',
        'Price' => 3200.00
    ]
];

$title = "Campus Shop Product Report";
$date = date('Y-m-d');

$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "===== CSV REPORT =====\n\n";
echo $csvExporter->export($rows);

echo "\n===== MARKDOWN REPORT =====\n\n";
echo $markdownExporter->export($rows);

echo "\n===== SAVING REPORTS =====\n";

$csvFile = saveReport($csvExporter, $rows, 'campus_shop_report');
$markdownFile = saveReport(
    $markdownExporter,
    $rows,
    'campus_shop_report'
);

echo "CSV saved to: " . $csvFile . "\n";
echo "Markdown saved to: " . $markdownFile . "\n";

echo "\n===== ABSTRACT CLASS TEST =====\n";

try {
    $test = new ReportExporter($title, $date);
} catch (Error $e) {
    echo "Cannot instantiate abstract class: "
        . $e->getMessage() . "\n";
}
