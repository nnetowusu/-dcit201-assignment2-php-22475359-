<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 5
class CsvExporter extends ReportExporter{
    public function getFileExtension(): string{
        return 'csv';
    }
    public function formatHeader(array $columns): string
    {
        return implode(',', array_map(
            static fn (string $col): string => '"' . str_replace('"', '""', $col) . '"',
            $columns
        ));
    }
    public function formatRow(array $row): string
    {
        return implode(',', array_map(
            static function (mixed $value): string {
                $str = (string) $value;
                return '"' . str_replace('"', '""', $str) . '"';
            },
            array_values($row)
        ));
    }
    public function formatFooter(int $count): string
    {
        return '""' . PHP_EOL . '"Records: ' . $count . '","' . $this->stamp($this->date) . '"';
    }
}