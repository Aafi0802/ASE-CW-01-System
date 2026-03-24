<?php
namespace App\Providers;

use App\Events\DeliveryFailed;
use App\Events\DeliveryRouteCreated;
use App\Events\InvoiceGenerated;
use App\Events\LowStockDetected;
use App\Events\OrderCancelled;
use App\Events\OrderConfirmed;
use App\Events\OrderDelivered;
use App\Events\OrderPlaced;
use App\Events\PaymentRecorded;
use App\Events\ReturnApproved;
use App\Events\ReturnRequested;
use App\Events\ReturnRejected;
use App\Events\StockTransferApproved;
use App\Events\StockTransferCompleted;
use App\Events\StockTransferRequested;
use App\Listeners\GenerateRestockNotice;
use App\Listeners\NotifyDriverOfNewRoute;
use App\Listeners\NotifyRdcManagerOfTransferRequest;
use App\Listeners\NotifyRdcStaffOfNewOrder;
use App\Listeners\NotifyStaffOfReturnRequest;
use App\Listeners\NotifyTransferApprovedParties;
use App\Listeners\NotifyTransferCompleted;
use App\Listeners\SendDeliveryConfirmationNotification;
use App\Listeners\SendDeliveryFailedNotification;
use App\Listeners\SendInvoiceToCustomer;
use App\Listeners\SendOrderCancelledNotification;
use App\Listeners\SendOrderConfirmationNotification;
use App\Listeners\SendOrderConfirmedNotification;
use App\Listeners\SendPaymentReceivedNotification;
use App\Listeners\SendReturnDecisionNotification;
use App\Listeners\UpdateTransitLog;
use App\Services\DeliveryService;
use App\Services\InventoryService;
use App\Services\InvoiceService;
use App\Services\NotificationService;
use App\Services\OrderService;
use App\Services\PaymentService;
use App\Services\ReportService;
use App\Services\ReturnService;
use App\Services\StockTransferService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

use App\Models\Order;
use App\Models\Inventory;
use App\Models\StockTransfer;
use App\Models\Delivery;
use App\Models\DeliveryRoute;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\ReturnRequest;
use App\Models\Product;
use App\Models\User;
use App\Models\Notification;
use App\Policies\OrderPolicy;
use App\Policies\InventoryPolicy;
use App\Policies\StockTransferPolicy;
use App\Policies\DeliveryPolicy;
use App\Policies\DeliveryRoutePolicy;
use App\Policies\InvoicePolicy;
use App\Policies\PaymentPolicy;
use App\Policies\ReturnRequestPolicy;
use App\Policies\ProductPolicy;
use App\Policies\UserPolicy;
use App\Policies\NotificationPolicy;
use Illuminate\Support\Facades\Gate;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(InventoryService::class);
        $this->app->singleton(OrderService::class);
        $this->app->singleton(StockTransferService::class);
        $this->app->singleton(DeliveryService::class);
        $this->app->singleton(InvoiceService::class);
        $this->app->singleton(PaymentService::class);
        $this->app->singleton(ReturnService::class);
        $this->app->singleton(NotificationService::class);
        $this->app->singleton(ReportService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register Policies
        Gate::policy(Order::class,         OrderPolicy::class);
        Gate::policy(Inventory::class,     InventoryPolicy::class);
        Gate::policy(StockTransfer::class, StockTransferPolicy::class);
        Gate::policy(Delivery::class,      DeliveryPolicy::class);
        Gate::policy(DeliveryRoute::class, DeliveryRoutePolicy::class);
        Gate::policy(Invoice::class,       InvoicePolicy::class);
        Gate::policy(Payment::class,       PaymentPolicy::class);
        Gate::policy(ReturnRequest::class, ReturnRequestPolicy::class);
        Gate::policy(Product::class,       ProductPolicy::class);
        Gate::policy(User::class,          UserPolicy::class);
        Gate::policy(Notification::class,  NotificationPolicy::class);

        // Order Events
        Event::listen(OrderPlaced::class, SendOrderConfirmationNotification::class);
        Event::listen(OrderPlaced::class, NotifyRdcStaffOfNewOrder::class);
        Event::listen(OrderConfirmed::class, SendOrderConfirmedNotification::class);
        Event::listen(OrderCancelled::class, SendOrderCancelledNotification::class);
        Event::listen(OrderDelivered::class, SendDeliveryConfirmationNotification::class);
        
        // Delivery Events
        Event::listen(DeliveryFailed::class, SendDeliveryFailedNotification::class);
        Event::listen(DeliveryRouteCreated::class, NotifyDriverOfNewRoute::class);
        
        // Stock Transfer Events
        Event::listen(StockTransferRequested::class, NotifyRdcManagerOfTransferRequest::class);
        Event::listen(StockTransferApproved::class, NotifyTransferApprovedParties::class);
        Event::listen(StockTransferApproved::class, UpdateTransitLog::class);
        Event::listen(StockTransferCompleted::class, NotifyTransferCompleted::class);
        Event::listen(StockTransferCompleted::class, UpdateTransitLog::class);
        
        // Billing Events
        Event::listen(InvoiceGenerated::class, SendInvoiceToCustomer::class);
        Event::listen(PaymentRecorded::class, SendPaymentReceivedNotification::class);
        
        // Return Events
        Event::listen(ReturnRequested::class, NotifyStaffOfReturnRequest::class);
        Event::listen(ReturnApproved::class, SendReturnDecisionNotification::class);
        Event::listen(ReturnRejected::class, SendReturnDecisionNotification::class);
        
        // Inventory Events
        Event::listen(LowStockDetected::class, GenerateRestockNotice::class);
    }
}
