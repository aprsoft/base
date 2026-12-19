<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Locality extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

	protected $guarded = ['id'];  
    
    public function sectors()
    {
		return $this->hasMany(Sector::class);		
	}    

    public function commune() 
    {
        return $this->belongsTo(Commune::class);
    }
}
