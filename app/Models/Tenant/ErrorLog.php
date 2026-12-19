<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class ErrorLog extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

    protected $guarded = ['id'];

    protected $casts = [          
        'errors' => 'array',
    ];
}
