<?php  // tests/Feature/Commands/GenerateDailySalesReportTest.php
namespace Tests\Feature\Commands;

use App\Mail\DailySalesReportMail;
use App\Models\Order;
use App\Models\User;
use App\Models\RdcCenter;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class GenerateDailySalesReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_generates_the_daily_sales_report_summary()
    {
        $rdc = RdcCenter::factory()->create();
        Order::factory()->create(['rdc_center_id' => $rdc->id, 'total_amount' => 1000, 'created_at' => now()->subDay(), 'status' => 'delivered']);

        Artisan::call('reports:daily-sales');
        $output = Artisan::output();

        $this->assertStringContainsString('Total Revenue', $output);
        $this->assertStringContainsString('LKR 1,000', $output);
    }

    public function test_it_sends_the_report_via_email_with_email_flag()
    {
        Mail::fake();
        Artisan::call('reports:daily-sales --email=admin@isdn.lk');

        Mail::assertQueued(DailySalesReportMail::class, function ($mail) {
            return $mail->hasTo('admin@isdn.lk');
        });
    }

    public function test_it_respects_the_custom_date_option()
    {
        $rdc = RdcCenter::factory()->create();
        $customDate = now()->subDays(5);
        Order::factory()->create(['rdc_center_id' => $rdc->id, 'total_amount' => 500, 'created_at' => $customDate, 'status' => 'delivered']);

        Artisan::call("reports:daily-sales --date=".$customDate->toDateString());
        $output = Artisan::output();

        $this->assertStringContainsString($customDate->format('d M Y'), $output);
        $this->assertStringContainsString('LKR 500', $output);
    }
}
