<?php
namespace App\Http\Middleware;

class EnsureTenantMember
{
    public function handle(Request $request, Closure $next)
    {
        $tenant = app(\App\Tenancy\CurrentTenant::class)->tenant;
        $user = $request->user();

        $isMember = $tenant && $user && $user->tenants()->whereKey($tenant->id)->exists();
        abort_unless($isMember, 403, 'Você não pertence a este workspace.');

        return $next($request);
    }
}
