<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class TrackOnlineUser
{
    public function handle($request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            // Update "online" cache
            Cache::put('user-is-online-' . $user->id, true, now()->addMinutes(5));

            // Update last seen time in DB
            $user->last_seen_at = now();
            $user->save();
        }

        return $next($request);
    }
}