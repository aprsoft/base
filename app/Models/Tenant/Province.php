<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Province extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

	protected $guarded = ['id'];

    public function communes(){
		return $this->hasMany(Commune::class);		
	}

    public function province() {

        return $this->belongsTo(Province::class);
    }
}
