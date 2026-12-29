<?php
// Name: Iibimiteeny Blossom aliodi
// Student ID: 22440481
// Question 4
declare(strict_types=1);

require_once __DIR__ . '/exporters.php';

chdir(__DIR__);

$rows = [
    ['Student ID' => '22440481', 'Name' => 'Iibimiteeny Blossom aliodi', 'Score' => 85],
    ['Student ID' => '23456789', 'Name' => 'Kofi Boateng', 'Score' => 72],
    ['Student ID' => '34567890', 'Name' => 'Esi Owusu', 'Score' => 91],
];

foreach ([new CsvExporter('Lab Scores', '2026-12-29'), new MarkdownExporter('Lab Scores', '2026-12-29')] as $exporter) {
    echo $exporter->export($rows) . "\n";
    echo 'Saved to ' . saveReport($exporter, $rows, 'lab-scores') . "\n\n";
}

try {
    new ReportExporter('Test', '2026-12-29');
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}