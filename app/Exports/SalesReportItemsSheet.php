<?php // app/Exports/SalesReportItemsSheet.php
namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SalesReportItemsSheet implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(protected Collection $orderItems) {}

    public function title(): string
    {
        return 'Order Line Items';
    }

    public function headings(): array
    {
        return ['Order Number', 'Order Date', 'Product', 'Quantity', 'Unit Price', 'Line Total'];
    }

    public function collection(): Collection
    {
        return $this->orderItems->map(fn($item) => [
            $item->order?->order_number,
            $item->order?->created_at?->format('Y-m-d'),
            $item->product?->name,
            $item->quantity,
            number_format($item->unit_price, 2),
            number_format($item->line_total, 2),
        ]);
    }
}
