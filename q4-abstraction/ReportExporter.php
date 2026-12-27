<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 3
abstract class ReportExporter implements Exportable{
    use Timestampable;

    public function __construct(protected readonly string $title, protected readonly string $date,){
    }

    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    protected function formatFooter(int $count): string{
        return "Records: {$count} | " . $this->stamp($this->date);
    }
// Sub-question 4
    final public function export(array $rows): string
    {
        if ($rows === []) {
            $lines = [$this->formatFooter(0)];
            return implode(PHP_EOL, $lines);
        }

        $columns = array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}