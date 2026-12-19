<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Sector extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

    protected $guarded = ['id'];

    public function locality() 
    {
        return $this->belongsTo(Locality::class);
    }
}
