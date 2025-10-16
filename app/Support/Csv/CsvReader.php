<?php

namespace App\Support\Csv;

use Illuminate\Support\Collection;
use League\Csv\Reader;

class CsvReader
{
    public function __construct(private string $path) {}

    public function toCollection(): Collection
    {
        $csv = Reader::createFromPath($this->path, 'r');
        $csv->setHeaderOffset(0);

        return collect($csv->getRecords())
            ->map(fn ($row) => array_change_key_case($row, CASE_LOWER))
            ->map(fn ($row) => array_map('trim', $row));
    }
}
