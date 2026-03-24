<?php  // app/Console/Commands/GenerateDailySalesReport.php
namespace App\Console\Commands;

use App\Mail\DailySalesReportMail;
use App\Models\AuditLog;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class GenerateDailySalesReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:daily-sales
                            {--date= : Date to report on (Y-m-d, default: yesterday)}
                            {--email= : Email address to send report to}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate and optionally email the daily sales summary report for all RDCs.';

    /**
     * Execute the console command.
     *
     * @param  ReportService  $reportService
     * @return int
     */
    public function handle(ReportService $reportService): int
    {
        $dateParam = $this->option('date');
        $date = $dateParam ? Carbon::parse($dateParam) : now()->subDay();
        $email = $this->option('email');

        $from = $date->copy()->startOfDay();
        $to   = $date->copy()->endOfDay();

        $this->info("Fetching data for: {$date->format('d M Y')}...");
        $summary = $reportService->getSalesSummary($from, $to);

        // Display in console
        $this->info("=== Daily Sales Report: {$date->format('d M Y')} ===");
        $this->table(
            ['Metric', 'Value'],
            [
                ['Total Revenue', 'LKR ' . number_format($summary['total_revenue'], 2)],
                ['Total Orders',  $summary['total_orders']],
                ['Avg Order Value', 'LKR ' . number_format($summary['average_order_value'], 2)],
            ]
        );

        $this->info("Top Products:");
        $this->table(
            ['Product', 'Revenue', 'Orders'],
            collect($summary['top_products'])->take(5)->map(fn($p) => [
                $p->product->name,
                number_format($p->revenue, 2),
                'N/A', // Quantity not directly in summary top_products but implied by revenue
            ])->toArray()
        );

        $this->info("Revenue by RDC:");
        $this->table(
            ['RDC', 'Revenue'],
            collect($summary['revenue_by_rdc'])->map(fn($r) => [
                $r->rdcCenter->name,
                number_format($r->revenue, 2),
            ])->toArray()
        );

        // Emailing
        if ($email) {
            Mail::to($email)->queue(new DailySalesReportMail($summary, $date));
            $this->info("Report queued to: {$email}");
        }

        // Audit Logging
        AuditLog::create([
            'event'      => 'daily_sales_report_generated',
            'new_values' => $summary,
            'user_id'    => null, // System-wide action
            'auditable_type' => 'System',
            'auditable_id'   => 0,
        ]);

        $this->info("Report generation complete.");

        return Command::SUCCESS;
    }
}
