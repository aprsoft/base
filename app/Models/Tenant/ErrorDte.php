<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class ErrorDte extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

    protected $guarded = ['id'];

}
