<?php
declare(strict_types=1);
require_once __DIR__ . '/reportexporter.php';
class csvexporter extends reportexporter
{public function getfileextension(): string
{
    return 'csv';
}

    protected function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn (string $col): string => '"' . str_replace('"', '""', $col) . '"',
            $columns
        ));
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_map(
            static function (mixed $value): string {
                $str = (string) $value;
                return '"' . str_replace('"', '""', $str) . '"';
            },
            array_values($row)
        ));
    }

}