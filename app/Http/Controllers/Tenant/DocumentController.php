<?php

namespace App\Http\Controllers\Tenant;

use App\Http\Controllers\Controller;

use App\Models\Tenant\Customer;
use App\Models\Tenant\Document;
use App\Models\Tenant\Meter;
use App\Models\Tenant\Supplier;
use App\Services\Dte\Get\DteGetManager;
use App\Services\Dte\Stamp\TimbrePdf417Service;
use Illuminate\Http\Request;


class DocumentController extends Controller
{
    public function index(Request $request, ?Supplier $supplier = null, ?Customer $customer = null, ?Meter $meter = null) 
    {
        $route      = $request->route();
        $hasParams  = ! empty($route->parameters());


        $entity = $hasParams
            ? null
            : match ($route->getName()) {
                'documents.customer.index'   => 'customers',
                'documents.supplier.index'   => 'suppliers',
                'documents.customer.overdue' => 'overdue',
                default                      => 'all',
            };

        return view('tenant.documents.index', [
            'entity'   => $entity,
            'customer' => $customer,
            'supplier' => $supplier,
            'meter'    => $meter,
            'title'    => 'test'
        ]); 
    }

    public function show(Document $document)
    {          
        return view('tenant.documents.show',compact('document'));
    } 

    public function create()
    {
        return view('tenant.documents.customer.create');
    }  

}
