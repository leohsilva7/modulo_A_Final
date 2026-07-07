@extends('layouts.app')
@section('title', 'Novo Animal')

@section('content')
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container-fluid"><a class="navbar-brand"
                                        href="{{ route('animal.create') }}">Novo Animal</a>
        </div>
    </nav>
    <div class="container my-2">
        <form action="{{ route('animal.store') }}" method="post"
              enctype="multipart/form-data">
            @csrf
            <x-input name="name" label="Nome"/>
            <x-input name="scientific_name" label="Nome Científico"/>
            <x-input name="description" label="Descrição"/>

            <x-input name="size" label="Tamanho" type="number"/>
            <x-input name="weight" label="Peso" type="number"/>


            <x-select class="mb-4" name="feed_class_id" :collection="$feedClasses" label="Classificação Alimentar"/>
            <x-select class="mb-4" name="extinction_risk_id" :collection="$risks" label="Risco de Extinção"/>
            <x-select class="mb-4" name="status_id" :collection="$status" label="Status de Operação"/>
            <x-select class="mb-4" name="category_id" :collection="$categories" label="Categoria"/>

            <x-input name="images[]" type="file" label="Imagens"/>

            <button type="submit" class="btn btn-primary">Criar</button>
        </form>
    </div>
@endsection
