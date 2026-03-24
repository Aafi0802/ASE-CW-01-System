<?php // app/Services/NotificationService.php
namespace App\Services;

use App\Models\Notification;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public function notify(User $user, string $type, string $title, string $message, array $data = []): void
    {
        Notification::create([
            'user_id' => $user->id,
            'type'    => $type,
            'title'   => $title,
            'message' => $message,
            'data'    => $data, 
            'is_read' => false,
        ]);
    }

    public function notifyRdcStaff(int $rdcId, string $type, string $title, string $message): void
    {
        $staffRoles = ['rdc_manager', 'rdc_clerk', 'logistics_officer'];

        // Specify 'web' guard because staff roles were seeded for web in Module 4
        $staff = User::where('rdc_center_id', $rdcId)
            ->primaryRole($staffRoles, 'web') 
            ->get();

        foreach ($staff as $user) {
            $this->notify($user, $type, $title, $message);
        }
    }

    public function notifyLowStock(int $rdcId, Product $product, int $currentQty): void
    {
        $this->notifyRdcStaff(
            $rdcId,
            'low_stock',
            "Low Stock Alert: {$product->name}",
            "Stock at {$currentQty} units — below reorder level"
        );
    }

    public function markAsRead(string $notificationId, User $user): void
    {
        Notification::where('id', $notificationId)
            ->where('user_id', $user->id)
            ->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
    }

    public function getUnread(User $user): Collection
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->orderByDesc('created_at')
            ->get();
    }

    public function getUnreadCount(User $user): int
    {
        return Notification::where('user_id', $user->id)
            ->where('is_read', false)
            ->count();
    }
    public static function sendOrderStatusUpdate(\App\Models\Order $order): void
    {
        if ($order->user?->email) {
            Mail::to($order->user->email)->send(new \App\Mail\OrderStatusUpdatedMail($order));
        }
    }
}
