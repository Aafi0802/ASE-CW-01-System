<?php  // tests/Feature/Commands/SendOverdueInvoiceRemindersTest.php
namespace Tests\Feature\Commands;

use App\Mail\InvoiceMail;
use App\Models\Invoice;
use App\Models\Order;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class SendOverdueInvoiceRemindersTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_sends_reminders_for_overdue_invoices()
    {
        Mail::fake();
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        $invoice = Invoice::factory()->create([
            'order_id' => $order->id, 
            'user_id' => $user->id,
            'status' => 'unpaid', 
            'due_date' => now()->subDays(1)
        ]);

        Artisan::call('invoices:send-reminders');

        Mail::assertQueued(InvoiceMail::class);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $user->id,
            'type'    => 'payment_overdue',
        ]);
    }

    public function test_dry_run_shows_invoices_without_sending_reminders()
    {
        Mail::fake();
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        Invoice::factory()->create(['order_id' => $order->id, 'user_id' => $user->id, 'status' => 'unpaid', 'due_date' => now()->subDays(1)]);

        Artisan::call('invoices:send-reminders --dry-run');

        Mail::assertNotQueued(InvoiceMail::class);
        $this->assertDatabaseMissing('notifications', ['type' => 'payment_overdue']);
    }

    public function test_skips_paid_invoices()
    {
        Mail::fake();
        $user = User::factory()->create();
        $order = Order::factory()->create(['user_id' => $user->id]);
        Invoice::factory()->create(['order_id' => $order->id, 'user_id' => $user->id, 'status' => 'paid', 'due_date' => now()->subDays(1)]);

        Artisan::call('invoices:send-reminders');

        Mail::assertNotQueued(InvoiceMail::class);
        $this->assertDatabaseMissing('notifications', ['type' => 'payment_overdue']);
    }
}
