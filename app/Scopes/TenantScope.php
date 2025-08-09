<?php
namespace App\Scopes;

use App\Tenancy\CurrentTenant;
use Illuminate\Database\Query\Builder;
use Illuminate\Database\Eloquent\Model;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model)
    {
        $tenant = app(CurrentTenant::class)->tenant;
        if($tenant){
            $builder->where($model->getTable().'.tenant_id', $tenant->id);
        }
    }
}
