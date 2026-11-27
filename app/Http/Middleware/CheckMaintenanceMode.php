<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->is('login', 'login/*', 'register', 'forgot-password', 'reset-password/*', 'up')) {
            return $next($request);
        }

        if (! $this->isMaintenanceModeEnabled()) {
            return $next($request);
        }

        if ($this->isBackendRoute($request)) {
            return $next($request);
        }

        abort(503);
    }

    private function isBackendRoute(Request $request): bool
    {
        if (! $request->user()) {
            return false;
        }

        return in_array('auth', $request->route()?->middleware() ?? [], true);
    }

    private function isMaintenanceModeEnabled(): bool
    {
        try {
            return (bool) Setting::query()->value('maintenance_mode');
        } catch (\Throwable) {
            return false;
        }
    }
}
