
@extends('layouts.tenant.app')

@section('content')
    <x-common.page-breadcrumb pageTitle="Editar usuario" />

    <div class="space-y-6">
        <livewire:tenant.user.edit-user :user="$user" />
    </div>
@endsection
