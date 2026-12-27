<?php

declare(strict_types=1);

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';
require_once __DIR__ . '/SaveReport.php';

$rows = [
    ['Student' => 'Augustina Mensah', 'Lab 1' => 18, 'Lab 2' => 19, 'Lab 3' => 17],
    ['Student' => 'Kwaku Botwe', 'Lab 1' => 15, 'Lab 2' => 17, 'Lab 3' => 16],
    ['Student' => 'Esther Owusu', 'Lab 1' => 20, 'Lab 2' => 18, 'Lab 3' => 19],
    ['Student' => 'Yaw Dankwa', 'Lab 1' => 14, 'Lab 2' => 16, 'Lab 3' => 15],
];

$title = 'DCIT 201 Lab Scores';
$date  = '2026-12-22';

$csvExporter      = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo "--- CSV Export ---\n";
$csvOutput = $csvExporter->export($rows);
echo $csvOutput . "\n\n";

echo "--- Markdown Export ---\n";
$markdownOutput = $markdownExporter->export($rows);
echo $markdownOutput . "\n\n";

$csvPath = saveReport($csvExporter, $rows, 'lab_scores');
$mdPath  = saveReport($markdownExporter, $rows, 'lab_scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n\n";

echo "--- Abstract Class Instantiation Check ---\n";
try{
    $abstractClass = ReportExporter::class;
    new $abstractClass($title, $date);
    echo "ERROR: ReportExporter was instantiated.\n";
}catch (\Error $e) {
    echo "Caught ReportExporter instantiation error: " . $e->getMessage() . "\n";
}
