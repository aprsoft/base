<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Typedocument extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

     protected $guarded=['id'];
}
