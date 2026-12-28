<?php
declare(strict_types=1);
require_once __DIR__ . '/exportable.php';
function savereport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . '/output';

    if (!is_dir($outputDir) && !mkdir($outputDir, 0775, true) && !is_dir($outputDir)) {
        throw new RuntimeException('Failed to create output directory: ' . $outputDir);
    }

    $content = $e->export($rows);
    $filename = $basename . '.' . $e->getfileextension();
    $fullPath = $outputDir . '/' . $filename;

    if (file_put_contents($fullPath, $content) === false) {
        throw new RuntimeException('Failed to write report to: ' . $fullPath);
    }

    return 'q4/output/' . $filename;

}