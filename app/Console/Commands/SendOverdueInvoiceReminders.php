<?php  // app/Console/Commands/SendOverdueInvoiceReminders.php
namespace App\Console\Commands;

use App\Mail\InvoiceMail;
use App\Models\Invoice;
use App\Services\InvoiceService;
use App\Services\NotificationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class SendOverdueInvoiceReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:send-reminders
                            {--days=0 : Minimum days overdue before sending reminder}
                            {--dry-run : Preview without sending}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send payment reminder notifications and emails to customers with overdue invoices.';

    /**
     * Execute the console command.
     *
     * @param  InvoiceService  $invoiceService
     * @param  NotificationService  $notificationService
     * @return int
     */
    public function handle(InvoiceService $invoiceService, NotificationService $notificationService): int
    {
        $days = (int) $this->option('days');
        $dryRun = $this->option('dry-run');
        $cutoff = now()->subDays($days);

        // Fetch overdue invoices based on cutoff
        $overdueInvoices = Invoice::where('status', 'unpaid')
            ->where('due_date', '<=', $cutoff)
            ->with(['order.user'])
            ->get();

        $count = $overdueInvoices->count();

        if ($count === 0) {
            $this->info("No overdue invoices found for the specified threshold ({$days} days).");
            return Command::SUCCESS;
        }

        $this->info("Found {$count} overdue invoices.");

        if ($dryRun) {
            $this->table(
                ['Invoice #', 'Customer', 'Amount Due', 'Due Date', 'Days Overdue'],
                $overdueInvoices->map(fn($inv) => [
                    $inv->invoice_number,
                    $inv->order->user->name,
                    'LKR ' . number_format($inv->total_amount - $inv->amount_paid, 2),
                    $inv->due_date->format('d M Y'),
                    now()->diffInDays($inv->due_date) . ' days',
                ])->toArray()
            );
            $this->warn("Dry run — no reminders sent.");
            return Command::SUCCESS;
        }

        foreach ($overdueInvoices as $invoice) {
            $user = $invoice->order->user;
            $balance = $invoice->total_amount - $invoice->amount_paid;

            // System Notification
            $notificationService->notify(
                $user,
                'payment_overdue',
                "Payment Overdue: Invoice #{$invoice->invoice_number}",
                "Your invoice #{$invoice->invoice_number} was due on {$invoice->due_date->format('d M Y')} and is now overdue. Please make payment at your earliest convenience. Outstanding: LKR " . number_format($balance, 2),
                ['invoice_id' => $invoice->id]
            );

            // Email Notification
            Mail::to($user->email)->queue(new InvoiceMail($invoice));

            $this->line("Reminder sent: {$invoice->invoice_number}");
        }

        $this->info("Done. {$count} reminders sent.");

        return Command::SUCCESS;
    }
}
