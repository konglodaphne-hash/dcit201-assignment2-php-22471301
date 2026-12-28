<?php
declare(strict_types=1);
require_once __DIR__ . '/reportexporter.php';
class markdownexporter extends reportexporter
{public function getfileextension(): string
{
    return 'md';
}

    protected function formatHeader(array $columns): string
    {
        $heading = '# ' . $this->title;
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return $heading . "\n\n" . $headerRow . "\n" . $separator;
    }

    protected function formatRow(array $row): string
    {
        $cells = array_map(
            static fn (mixed $value): string => str_replace('|', '\\|', (string) $value),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return "\n" . parent::formatFooter($count);
    }

}