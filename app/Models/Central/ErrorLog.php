<?php

namespace App\Models\Central;

use Illuminate\Database\Eloquent\Model;

class ErrorLog extends Model
{
    use \Stancl\Tenancy\Database\Concerns\CentralConnection;

    protected $guarded = ['id'];

    protected $casts = [          
        'errors' => 'array',
    ];
}
