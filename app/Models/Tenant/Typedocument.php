<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Typedocument extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

     protected $guarded=['id'];
}
