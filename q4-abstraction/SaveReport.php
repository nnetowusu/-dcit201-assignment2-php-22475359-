<?php
// Nana-Nhyira Ennepa Owusu(22475359)
declare(strict_types=1);


function saveReport(Exportable $e, array $rows, string $basename): string{
    $dir = __DIR__ . '/output';

    if (!is_dir($dir) && !mkdir($dir, 0777, true) && !is_dir($dir)){
        throw new \RuntimeException("Failed to create output directory: {$dir}");
    }

    $content = $e->export($rows);
    $path = $dir . '/' . $basename . '.' . $e->getFileExtension();

    if (file_put_contents($path, $content) === false){
        throw new \RuntimeException("Failed to write report to: {$path}");
    }

    return $path;
}

