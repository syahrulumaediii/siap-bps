<?php

namespace Database\Seeders\Concerns;

use RuntimeException;

trait ReadsCsv
{
    /**
     * Read a CSV file from database/seeders/data as associative rows.
     *
     * @return array<int, array<string, string>>
     */
    protected function readCsv(string $filename): array
    {
        $path = database_path('seeders/data/' . $filename);

        if (! is_file($path)) {
            throw new RuntimeException("File CSV tidak ditemukan: {$path}");
        }

        $handle = fopen($path, 'rb');

        if ($handle === false) {
            throw new RuntimeException("File CSV tidak dapat dibaca: {$path}");
        }

        $header = fgetcsv($handle, null, ',', '"', '');

        if ($header === false) {
            fclose($handle);

            return [];
        }

        $header = array_map(
            fn(mixed $column): string => trim((string) $column),
            $header
        );
        $header[0] = preg_replace('/^\xEF\xBB\xBF/', '', $header[0]) ?? $header[0];

        $rows = [];
        $columnCount = count($header);

        while (($values = fgetcsv($handle, null, ',', '"', '')) !== false) {
            if ($values === [null] || (count($values) === 1 && trim((string) $values[0]) === '')) {
                continue;
            }

            $values = array_pad($values, $columnCount, null);
            $row = array_combine($header, array_slice($values, 0, $columnCount));

            if ($row === false) {
                continue;
            }

            $rows[] = array_map(
                fn(mixed $value): string => trim((string) $value),
                $row
            );
        }

        fclose($handle);

        return $rows;
    }

    /**
     * Get a trimmed string value from a CSV row.
     *
     * @param  array<string, string>  $row
     */
    protected function csvValue(array $row, string $key): string
    {
        return trim((string) ($row[$key] ?? ''));
    }
}
