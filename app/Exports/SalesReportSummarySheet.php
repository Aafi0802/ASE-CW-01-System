<?php // app/Exports/SalesReportSummarySheet.php
namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesReportSummarySheet implements FromArray, WithTitle
{
    public function __construct(protected array $summary) {}

    public function title(): string
    {
        return 'Summary';
    }

    public function array(): array
    {
        return [
            ['Metric', 'Value'],
            ['Total Revenue', number_format($this->summary['total_revenue'], 2)],
            ['Total Orders', $this->summary['total_orders']],
            ['Average Order Value', number_format($this->summary['average_order_value'], 2)],
            [],
            ['Top Products by Revenue'],
            ['Product', 'Revenue'],
            ...collect($this->summary['top_products'])
                ->map(fn($p) => [$p->product?->name ?? 'Unknown', number_format($p->revenue, 2)])
                ->toArray(),
        ];
    }
}
