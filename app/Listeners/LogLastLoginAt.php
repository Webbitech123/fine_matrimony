<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Login;
use Illuminate\Support\Facades\Cache;
use Carbon\Carbon;

class LogLastLoginAt
{
    public function handle(Login $event)
    {
        $user = $event->user;
    
        $user->last_seen_at = now();
        $user->save();
    
        // Log::info("User {$user->id} last login saved as {$user->last_seen_at}");
    
        Cache::put('user-is-online-' . $user->id, true, now()->addMinutes(5));
    }
}
