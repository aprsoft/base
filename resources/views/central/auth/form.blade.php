@extends('layouts.central.app')
@section('content')
<section style="max-width:420px;margin:3rem auto">
@if($mode === 'login')
<h1>Ingresar a central</h1><form method="POST" action="{{ route('central.authenticate') }}">@csrf
<label>Correo <input type="email" name="email" value="{{ old('email') }}" required autocomplete="username"></label><label>Contraseña <input type="password" name="password" required autocomplete="current-password"></label><button>Ingresar</button></form><p><a href="{{ route('central.password.request') }}">Recuperar contraseña</a></p>
@elseif($mode === 'forgot')
<h1>Recuperar contraseña</h1><form method="POST" action="{{ route('central.password.email') }}">@csrf<label>Correo <input type="email" name="email" required></label><button>Enviar enlace</button></form>
@else
<h1>Nueva contraseña</h1><form method="POST" action="{{ route('central.password.update') }}">@csrf<input type="hidden" name="token" value="{{ $token }}"><label>Correo <input type="email" name="email" value="{{ old('email', $email) }}" required></label><label>Contraseña <input type="password" name="password" required minlength="12" autocomplete="new-password"></label><label>Confirmar <input type="password" name="password_confirmation" required minlength="12" autocomplete="new-password"></label><button>Guardar</button></form>
@endif
@if($mode !== 'login')<p><a href="{{ route('central.login') }}">Volver al ingreso</a></p>@endif
</section>
@endsection