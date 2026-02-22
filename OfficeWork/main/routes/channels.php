<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\Log;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

Broadcast::channel('test-channel', function ($user) {
    \Illuminate\Support\Facades\Log::info('Test channel callback invoked', ['user' => $user]);
    return true;
});

Broadcast::channel('user.{id}', function ($user, $id) {
     return $user && (string) $user->id === (string) $id;
});

Broadcast::channel('business.{businessId}.notifications', function ($businessId) {
        Log::info('Business notifications channel callback', ['businessId' => $businessId]);
    return true;
});

Broadcast::channel('business.{businessId}.workorder', function ($user, $businessId, $workorderId) {
    return true;
});
