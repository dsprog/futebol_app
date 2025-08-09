<?php
namespace App\Http\Middleware;

class EnsureTenantAdmin
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = app(\App\Tenancy\CurrentTenant::class)->tenant;
        $user = $request->user();

        $isAdmin = $tenant && $user
            && $user->tenants()
                    ->where('tenant_id', $tenant->id)
                    ->wherePivot('role', 'admin')
                    ->exists();

        abort_unless($isAdmin, 403, 'Ação restrita a administradores.');
        return $next($request);
    }
}
