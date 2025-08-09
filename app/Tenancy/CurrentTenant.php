<?php
namespace App\Tenancy;

class CurrentTenant
{
    public function __construct(public ?Tenant $tenant = null){}
}
