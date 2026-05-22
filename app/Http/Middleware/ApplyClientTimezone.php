<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApplyClientTimezone
{
    public function handle(Request $request, Closure $next): Response
    {
        $timezone = trim((string) ($request->header('X-Client-Timezone') ?: $request->cookie('hb_tz', '')));

        if ($timezone !== '' && in_array($timezone, timezone_identifiers_list(), true)) {
            config(['app.timezone' => $timezone]);
            date_default_timezone_set($timezone);
        }

        return $next($request);
    }
}

