<?php
declare(strict_types=1);
require_once __DIR__ . '/csvexporter.php';
require_once __DIR__ . '/markdownexporter.php';
require_once __DIR__ . '/savereport.php';

$scores = [
    ['Student' => 'Ama Mensah', 'Lab 1' => 18, 'Lab 2' => 19, 'Total' => 37],
    ['Student' => 'Kwame Boateng', 'Lab 1' => 15, 'Lab 2' => 17, 'Total' => 32],
    ['Student' => 'Efua Darko', 'Lab 1' => 20, 'Lab 2' => 18, 'Total' => 38],
];

$date = '2026-12-28';

$csvExporter = new Csvexporter('DCIT 201 Lab Scores', $date);
$mdExporter = new markdownexporter('DCIT 201 Lab Scores', $date);

echo "--- CSV Export ---\n";
$csvOutput = $csvExporter->export($scores);
echo $csvOutput . "\n";

echo "--- Markdown Export ---\n";
$mdOutput = $mdExporter->export($scores);
echo $mdOutput . "\n";

$csvPath = saveReport($csvExporter, $scores, 'lab_scores');
$mdPath = saveReport($mdExporter, $scores, 'lab_scores');

echo "Saved CSV to: {$csvPath}\n";
echo "Saved Markdown to: {$mdPath}\n";

try {
    // @phpstan-ignore-next-line
    $exporter = new reportexporter('Invalid', $date);
} catch (Error $e) {
    echo 'Cannot instantiate ReportExporter: ' . $e->getMessage() . "\n";
}