<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

/**
 * Expected columns (header row, case-insensitive, spaces -> underscores
 * handled automatically by Maatwebsite\Excel's WithHeadingRow):
 * name | scientific_name | barcode | description | category | manufacturer
 * | dosage | type | quantity | price | expiration_date | batch_number
 */
class MedicineImport implements ToCollection, WithHeadingRow
{
    public function collection(\Illuminate\Support\Collection $rows): void
    {
        // Intentionally left empty — the ExcelImportService reads the
        // sheet via Excel::toCollection() and processes rows itself so it
        // can report per-row success/failure instead of failing the whole file.
    }
}
