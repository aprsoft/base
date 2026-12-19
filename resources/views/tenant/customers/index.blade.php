@extends('layouts.tenant.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Clientes" />

    <div class="space-y-6">
        
        <livewire:tenant.customer.customer-table
            :routeName="$routeName"
        />
    
    </div>
@endsection
