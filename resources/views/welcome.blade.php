@extends('layouts.app')
@section('title', 'ZooSystem Management')

@section('content')
    <div class="d-flex align-items-center justify-content-center flex-column">
        <h1>Bem-vindo(a) ao ZooSystem Management</h1>
        <div class="buttons d-flex align-items-center justify-content-center gap-2">
            <a href="{{ route('login') }}" class="btn btn-warning">Acessar</a>
            <a href="{{ route('register') }}" class="btn btn-info">Cadastrar</a>
        </div>
    </div>
@endsection
