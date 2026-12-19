@extends('layouts.tenant.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Usuarios" />

    <div class="space-y-6">
        
        <livewire:tenant.user.user-table/> 
    
    </div>
@endsection

