<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;
use App\Models\Tenant\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $routeName = $request->route()->getName();        

        return view('tenant.customers.index',compact('routeName'));
    }

 
    public function create()
    {
        return view('tenant.customers.create');
    }


   
    public function show(Customer $customer)
    {
        return view('tenant.customers.show',compact('customer'));
    }

   
    public function edit(string $id)
    {
        //
    }


}
