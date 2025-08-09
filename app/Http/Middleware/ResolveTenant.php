<?php
namespace App\Http\Middleware;

class ResolveTenant
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = $request->route('tenant'); // binding {tenant:slug}
        if ($tenant instanceof \App\Models\Tenant) {
            app()->instance(\App\Tenancy\CurrentTenant::class, new \App\Tenancy\CurrentTenant($tenant));
            view()->share('currentTenant', $tenant);
        }
        return $next($request);
    }
}
