<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

	protected $guarded = ['id'];
	
	public function provinces(){
		return $this->hasMany(Province::class);		
	}
}
