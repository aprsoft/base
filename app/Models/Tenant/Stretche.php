<?php

namespace App\Models\Tenant;

use Illuminate\Database\Eloquent\Model;

class Stretche extends Model
{
    use \Stancl\Tenancy\Database\Concerns\TenantConnection;

	protected $guarded = ['id'];


	//-------------------- Scope --------------------//

		public function scopeVigentes($query)
		{
			$query->where('estado_tramo', 'VIGENTE')
				->orderBy('inicio','asc');        
		}
    
}
