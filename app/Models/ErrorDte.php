<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErrorDte extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

    protected $guarded = ['id'];

}
