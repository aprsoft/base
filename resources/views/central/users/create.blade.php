@extends('layouts.central.app')

@section('content')
    <x-common.page-breadcrumb :page-title="$title" />

    <div class="space-y-6">      
      
        <livewire:central.user.user-create/>
        
    </div>
@endsection

