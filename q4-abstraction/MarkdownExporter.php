<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 6
class MarkdownExporter extends ReportExporter
{
    public function getFileExtension(): string
    {
        return 'md';
    }

    public function formatHeader(array $columns): string
    {
        $heading = "# {$this->title}";
        $headerRow = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return implode(PHP_EOL, [$heading, $headerRow, $separator]);
    }

    public function formatRow(array $row): string
    {
        $cells = array_map(
            static fn(mixed $value): string => str_replace('|', '\\|', (string)$value),
            array_values($row)
        );

        return '| ' . implode(' | ', $cells) . ' |';
    }

    public function formatFooter(int $count): string
    {
        return PHP_EOL . '*' . parent::formatFooter($count) . '*';
    }
}