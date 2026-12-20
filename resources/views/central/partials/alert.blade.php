@if(session('status'))
    <div class="mb-4">
        <x-ui.alert variant="success" :message="session('status')" />
    </div>
@endif

@if($errors->any())
    <div class="mb-4">
        <x-ui.alert variant="error" title="Revisa los datos ingresados">
            <ul class="list-disc pl-5 text-sm text-gray-700 dark:text-gray-300">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </x-ui.alert>
    </div>
@endif

@if(session('error'))
    <div class="mb-4">
        <x-ui.alert variant="error" :message="session('error')" />
    </div>
@endif
