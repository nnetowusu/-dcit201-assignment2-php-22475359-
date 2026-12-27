<?php
// Nana-Nhyira Ennepa Owusu(22475359)
// Sub-question 1
declare(strict_types=1);
interface Exportable{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
// Sub-question 2
trait Timestampable{
    public function stamp(string $date): string{
        return "Generated on {$date}";
    }
}