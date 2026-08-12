<?php

namespace App\Services;

use App\Imports\MedicineImport;
use App\Models\Category;
use App\Models\ExcelImportLog;
use App\Models\Inventory;
use App\Models\Medicine;
use App\Models\Pharmacy;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Facades\Excel;

class ExcelImportService
{
    private const VALID_TYPES = [
        'tablet', 'capsule', 'syrup', 'injection',
        'cream', 'drops', 'medical_device', 'other',
    ];

    public function import(Pharmacy $pharmacy, UploadedFile $file): ExcelImportLog
    {
        /** @var \Illuminate\Support\Collection $sheets */
        $sheets = Excel::toCollection(new MedicineImport, $file);
        $rows = $sheets->first(); // first sheet

        $totalRows = $rows->count();
        $importedRows = 0;
        $errors = [];

        foreach ($rows as $index => $row) {
            $rowNumber = $index + 2; // +1 for zero-index, +1 for header row
            $data = $row->toArray();

            $validator = Validator::make($data, [
                'name' => ['required', 'string', 'max:255'],
                'scientific_name' => ['nullable', 'string', 'max:255'],
                'barcode' => ['nullable', 'string', 'max:100'],
                'description' => ['nullable', 'string'],
                'category' => ['required', 'string', 'max:255'],
                'manufacturer' => ['nullable', 'string', 'max:255'],
                'dosage' => ['nullable', 'string', 'max:100'],
                'type' => ['required', 'string', 'in:' . implode(',', self::VALID_TYPES)],
                'quantity' => ['required', 'integer', 'min:0'],
                'price' => ['required', 'numeric', 'min:0'],
                'expiration_date' => ['required'],
                'batch_number' => ['required', 'string', 'max:100'],
            ]);

            if ($validator->fails()) {
                $errors[] = [
                    'row' => $rowNumber,
                    'errors' => $validator->errors()->all(),
                ];

                continue;
            }

            try {
                DB::transaction(function () use ($data, $pharmacy) {
                    $category = Category::firstOrCreate(
                        ['name' => trim($data['category'])],
                        ['slug' => \Illuminate\Support\Str::slug($data['category'])]
                    );

                    $medicine = Medicine::firstOrCreate(
                        ['barcode' => $data['barcode'] ?? null],
                        [
                            'name' => $data['name'],
                            'scientific_name' => $data['scientific_name'] ?? null,
                            'description' => $data['description'] ?? null,
                            'category_id' => $category->id,
                            'manufacturer' => $data['manufacturer'] ?? null,
                            'dosage' => $data['dosage'] ?? null,
                            'type' => $data['type'],
                        ]
                    );

                    Inventory::updateOrCreate(
                        [
                            'pharmacy_id' => $pharmacy->id,
                            'medicine_id' => $medicine->id,
                            'batch_number' => $data['batch_number'],
                        ],
                        [
                            'quantity' => $data['quantity'],
                            'price' => $data['price'],
                            'expiration_date' => $data['expiration_date'],
                        ]
                    );
                });

                $importedRows++;
            } catch (\Throwable $e) {
                $errors[] = [
                    'row' => $rowNumber,
                    'errors' => [$e->getMessage()],
                ];
            }
        }

        return ExcelImportLog::create([
            'pharmacy_id' => $pharmacy->id,
            'file_name' => $file->getClientOriginalName(),
            'total_rows' => $totalRows,
            'imported_rows' => $importedRows,
            'failed_rows' => $totalRows - $importedRows,
            'errors' => $errors,
        ]);
    }
}
