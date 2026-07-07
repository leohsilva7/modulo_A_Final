@extends('layouts.app')
@section('title', 'Login')

@section('content')
    @error('error')
    <p class="text-danger">{{ $message }}</p>
    @enderror
    <form action="{{ route('auth.login') }}" method="post">
        @csrf

        <label for="email-id" class="form-label">Email</label>
        <input type="email" name="email" id="email-id" required class="form-control">
        @error('email')
        <p class="text-danger">{{ $message }}</p>
        @enderror

        <label for="password-id" class="form-label">Senha</label>
        <input type="password" name="password" id="password-id" required class="form-control">
        @error('password')
        <p class="text-danger">{{ $message }}</p>
        @enderror


        <button type="submit" class="btn btn-primary mt-2">Entrar</button>
    </form>
@endsection
