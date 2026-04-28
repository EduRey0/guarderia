@extends('layouts.app')

@section('content')
<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email -->
    <div class="mb-3 text-start">
        <label for="email" class="form-label">Correo electrónico</label>

        <input id="email" type="email"
            class="form-control @error('email') is-invalid @enderror"
            name="email"
            value="{{ old('email') }}"
            required autocomplete="email" autofocus>

        @error('email')
            <span class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <!-- Password -->
    <div class="mb-3 text-start">
        <label for="password" class="form-label">Contraseña</label>

        <input id="password" type="password"
            class="form-control @error('password') is-invalid @enderror"
            name="password"
            required autocomplete="current-password">

        @error('password')
            <span class="invalid-feedback d-block">
                <strong>{{ $message }}</strong>
            </span>
        @enderror
    </div>

    <!-- Remember -->
    <div class="mb-3 form-check text-start">
        <input class="form-check-input" type="checkbox"
            name="remember" id="remember"
            {{ old('remember') ? 'checked' : '' }}>

        <label class="form-check-label" for="remember">
            Recordarme
        </label>
    </div>

    <!-- Botón -->
    <div class="d-grid mb-3">
        <button type="submit" class="btn btn-primary">
            Iniciar sesión
        </button>
    </div>

    <!-- Forgot -->
    @if (Route::has('password.request'))
        <div class="text-center">
            <a href="{{ route('password.request') }}">
                ¿Olvidaste tu contraseña?
            </a>
        </div>
    @endif

</form>
@endsection