<?php // app/Http/Controllers/Api/NotificationController.php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\NotificationResource;
use App\Models\Notification;
use App\Services\NotificationService;
use Illuminate\Http\JsonResponse;

class NotificationController extends Controller
{
    public function __construct(protected NotificationService $notificationService) {}

    public function index(): JsonResponse
    {
        $notifications = Notification::where('user_id', auth()->id())
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return NotificationResource::collection($notifications)->response();
    }

    public function unread(): JsonResponse
    {
        $notifications = $this->notificationService->getUnread(auth()->user());
        $unreadCount = $this->notificationService->getUnreadCount(auth()->user());

        return NotificationResource::collection($notifications)
            ->additional(['meta' => ['unread_count' => $unreadCount]])
            ->response();
    }

    public function markRead(string $id): JsonResponse
    {
        $notification = Notification::findOrFail($id);
        $this->authorize('markRead', $notification);
        
        $this->notificationService->markAsRead($notification->id, auth()->user());

        return response()->json(['message' => "Notification marked as read"]);
    }

    public function markAllRead(): JsonResponse
    {
        Notification::where('user_id', auth()->id())
            ->where('is_read', false)
            ->update([
                'is_read' => true,
                'read_at' => now()
            ]);

        return response()->json(['message' => "All notifications marked as read"]);
    }
}
