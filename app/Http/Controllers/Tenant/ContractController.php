<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\CustomerMeter;
use Illuminate\Http\Request;

class ContractController extends Controller
{
 
    public function index(Request $request)
    {        

        $routeName = $request->route()->getName();

        $estadoContrato = match ($routeName) {
            'contracts.active.index'     => 'VIGENTE',
            'contracts.terminated.index' => 'TERMINADO',
            default => 'all',
        };

        return view('tenant.contracts.index',compact('estadoContrato') );
    }
   
    public function create()
    {
        return view('tenant.contracts.create');
    }

    public function show(CustomerMeter $contract)
    {
        return view('tenant.contracts.show',compact('contract') );
    }

    public function edit(CustomerMeter $contract)
    {
        return view('tenant.contracts.edit',compact('contract') );
    }
   

}
