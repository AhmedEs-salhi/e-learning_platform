<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        \Log::debug('RoleMiddleware', [
            'url'        => $request->fullUrl(),
            'route_name' => $request->route()?->getName(),
            'middleware' => $request->route()?->gatherMiddleware(),
            'expected'   => $role,
            'actual'     => $request->user()?->role?->name,
        ]);
//        dd($request->user()->role->name . ' ' . $role);
        //dd($role);
        if (! $request->user() || $request->user()->role->name !== $role) {
            abort(403, 'Unauthorized action.');
        }
        return $next($request);
    }
}
