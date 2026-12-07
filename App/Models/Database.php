<?php

namespace App\Models;

use RuntimeException;

class Database
{
    public function __construct(private string $fileName)
    {
        if (! file_exists($fileName)) {
            throw new RuntimeException('File not found: ' . $fileName);
        }
    }

    public function readRows(?callable $rowMapper = null): array
    {
        $handle = fopen($this->fileName, 'r');
        if ($handle === false) {
            throw new RuntimeException('Unable to open file: ' . $this->fileName);
        }

        try {
            fgetcsv($handle, 0, ',', '"', '');
            $rows = [];
            while (($row = fgetcsv($handle, 0, ',', '"', '')) !== false) {
                $rows[] = $rowMapper ? $rowMapper($row) : $row;
            }

            return $rows;
        } finally {
            fclose($handle);
        }
    }

    public function appendRow(array $row): bool
    {
        $handle = fopen($this->fileName, 'a');
        if ($handle === false) {
            return false;
        }

        try {
            return fputcsv($handle, $row, ',', '"', '') !== false;
        } finally {
            fclose($handle);
        }
    }

    /**
     * Atomically rewrite data rows while preserving the CSV header.
     * $mutator receives each row and returns an updated row, null to drop, or false to abort.
     */
    public function rewriteRows(callable $mutator): bool
    {
        $source = fopen($this->fileName, 'r');
        if ($source === false) {
            return false;
        }

        $tempFileName = tempnam(dirname($this->fileName), 'csv_');
        if ($tempFileName === false) {
            fclose($source);
            return false;
        }

        $temp = fopen($tempFileName, 'w');
        if ($temp === false) {
            fclose($source);
            @unlink($tempFileName);
            return false;
        }

        $committed = false;
        try {
            $header = fgetcsv($source, 0, ',', '"', '');
            if ($header !== false && fputcsv($temp, $header, ',', '"', '') === false) {
                return false;
            }

            while (($row = fgetcsv($source, 0, ',', '"', '')) !== false) {
                $next = $mutator($row);
                if ($next === false) {
                    return false;
                }
                if ($next === null) {
                    continue;
                }
                if (fputcsv($temp, $next, ',', '"', '') === false) {
                    return false;
                }
            }

            fclose($temp);
            $temp = null;
            fclose($source);
            $source = null;

            $committed = rename($tempFileName, $this->fileName);
            return $committed;
        } finally {
            if ($temp !== null) {
                fclose($temp);
            }
            if ($source !== null) {
                fclose($source);
            }
            if (! $committed && file_exists($tempFileName)) {
                unlink($tempFileName);
            }
        }
    }
}
