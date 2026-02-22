<?php

namespace App\Http\Services\Api;

use App\Models\Api\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;

class NotificationService
{
    public static int $COUNT = 10;
    /**
     * @return Builder
     */
    public static function build(): Builder
    {
        return Notification::query();
    }


    /**
     * @param $request
     * @return mixed
     */
    public static function get($request): mixed
    {
        $query = Auth::user()->notifications()->select('notifications.*');

        $showOnlyUnread = filter_var($request->query('show_only_unread'), FILTER_VALIDATE_BOOLEAN);

        if ($showOnlyUnread) {
            $query->wherePivot('is_read', false);
        }

        return $query->latest('notifications.created_at')->cursorPaginate(self::$COUNT, ['notifications.created_at']);
    }


    /**
     * @param $request
     * @return void
     */
    public static function markAsRead($request): void
    {
        foreach ($request->input('notifications') as $notificationId) {
            $notification = Notification::findOrFail($notificationId);
            $notification->recipients()->updateExistingPivot(Auth::id(), ['is_read' => true]);
        }
    }
}
