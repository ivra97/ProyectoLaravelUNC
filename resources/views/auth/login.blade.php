@extends('layouts.app')

@section('title', 'SiMEP - Ingresar')

@section('content')
    <div class="contact">
        <div class="container">
            <div class="titlepage text_align_center">
                <h1>Ingrese sus datos de <span class="blue_light">acceso</span></h1>
            </div>
            <div class="login-panel">
                <form class="main_form" method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <label class="label" for="username">Usuario</label>
                    <input class="login" id="username" name="username" value="{{ old('username') }}" required autofocus>
                    <label class="label" for="password">Contraseña</label>
                    <input class="login" id="password" name="password" type="password" required>
                    @error('username')
                        <p class="alert alert-danger">{{ $message }}</p>
                    @enderror
                    @error('password')
                        <p class="alert alert-danger">{{ $message }}</p>
                    @enderror
                    <button class="send_btn" type="submit">Ingresar</button>
                </form>
            </div>
        </div>
    </div>
@endsection
