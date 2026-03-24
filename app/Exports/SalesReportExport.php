<?php // app/Exports/SalesReportExport.php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class SalesReportExport implements WithMultipleSheets
{
    use Exportable;

    public function __construct(
        protected array $summary,
        protected Collection $orderItems
    ) {}

    public function sheets(): array
    {
        return [
            new SalesReportSummarySheet($this->summary),
            new SalesReportItemsSheet($this->orderItems),
        ];
    }
}
