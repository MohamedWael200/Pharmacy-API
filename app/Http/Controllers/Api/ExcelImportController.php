<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Excel\ImportMedicineExcelRequest;
use App\Http\Resources\ExcelImportLogResource;
use App\Models\ExcelImportLog;
use App\Services\ExcelImportService;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class ExcelImportController extends Controller
{
    use ApiResponse;

    public function __construct(private ExcelImportService $excelImportService)
    {
    }

    public function store(ImportMedicineExcelRequest $request)
    {
        $log = $this->excelImportService->import($request->user()->pharmacy, $request->file('file'));

        return $this->success(
            new ExcelImportLogResource($log),
            "Import finished: {$log->imported_rows} imported, {$log->failed_rows} failed."
        );
    }

    public function index(Request $request)
    {
        $logs = ExcelImportLog::where('pharmacy_id', $request->user()->pharmacy->id)
            ->latest()
            ->paginate($request->integer('per_page', 15));

        return $this->success(ExcelImportLogResource::collection($logs)->response()->getData(true));
    }
}
