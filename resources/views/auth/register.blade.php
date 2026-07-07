@extends('layouts.app')
@section('title', 'Cadastro')

@section('content')
    <form action="{{ route('auth.register') }}" method="post">
        @csrf
        <label for="name-id" class="form-label">Nome</label>
        <input type="text" name="name" id="name-id" required class="form-control">
        @error('name')
        <p class="text-danger">{{ $message }}</p>
        @enderror

        <label for="email-id" class="form-label">Email</label>
        <input type="email" name="email" id="email-id" required class="form-control">
        @error('email')
        <p class="text-danger">{{ $message }}</p>
        @enderror

        <label for="password-id" class="form-label">Senha</label>
        <input type="password" name="password" id="password-id" required class="form-control">
        <button type="button" class="btn btn-info" id="password-show">Mostrar</button>
        @error('password')
        <p class="text-danger">{{ $message }}</p>
        @enderror

        <label for="password-confirmation-id" class="form-label">Confirmar Senha</label>
        <input type="password" name="password_confirmation" id="password-confirmation-id" required class="form-control">
        <button type="button" class="btn btn-info" id="password-confirmation-show">Mostrar</button>
        @error('password_confirmation')
        <p class="text-danger">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-primary mt-2">Cadastrar</button>
    </form>
    <script>
        const passwordInput = document.getElementById('password-id');
        const passwordConfirmationInput = document.getElementById('password-confirmation-id');

        function show(element) {
            if (element.type === 'password') {
                element.type = 'text';
            } else {
                element.type = 'password';
            }
        }

        document.getElementById('password-show').onclick = () => show(passwordInput);
        document.getElementById('password-confirmation-show').onclick = () => show(passwordConfirmationInput);
    </script>
@endsection
