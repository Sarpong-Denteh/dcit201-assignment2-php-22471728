<?php
declare(strict_types=1);

// Name: DENTEH SARPONG | Student ID: 22471728 | Question: Q4 Abstraction

require_once __DIR__ . '/ReportExporter.php';

$rows = [
    ['Student ID' => '22471728', 'Name' => 'Ama Mensah', 'Score' => 82],
    ['Student ID' => '22471729', 'Name' => 'Kwame Boateng', 'Score' => 76],
    ['Student ID' => '22471730', 'Name' => 'Akosua Addo', 'Score' => 68],
];

$csv = new CsvExporter('Student Lab Scores', '2026-12-26');
$markdown = new MarkdownExporter('Student Lab Scores', '2026-12-26');

echo "CSV export:\n{$csv->export($rows)}\n\n";
echo "Markdown export:\n{$markdown->export($rows)}\n\n";

echo 'Saved: ' . saveReport($csv, $rows, 'student-scores') . "\n";
echo 'Saved: ' . saveReport($markdown, $rows, 'student-scores') . "\n";

try {
    new ReportExporter('Test', '2026-12-26');
} catch (Error $error) {
    echo "Abstract-class test: {$error->getMessage()}\n";
}
