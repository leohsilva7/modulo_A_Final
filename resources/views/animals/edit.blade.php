@extends('layouts.app')
@section('title', 'Editar ' . $animal->name)

@section('content')
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container-fluid"><a class="navbar-brand"
                                        href="{{ route('animal.edit', $animal->id) }}">Editar {{ $animal->name }}</a>
        </div>
    </nav>
    <div class="container my-2">
        <form action="{{ route('animal.update', $animal->id) }}" method="post" class="w-100"
              enctype="multipart/form-data">
            @method('PUT')
            @csrf

            <div class="images d-flex align-items-center justify-content-center gap-2 mt-2">
                @forelse($animal->pictures as $picture)
                    <img class="w-25 h-25" src="{{ asset("animals/{$picture->filepath}") }}"
                         alt="Imagem do Animal {{ $animal->name }}">
                    <input type="checkbox" class="form-check" name="remove_images[]" id="image-{{ $picture->id }}"
                           value="{{ $picture->id }}">
                    <label for="image-{{ $picture->id }}" class="form-check-label mb-0">Remover Imagem?</label>
                @empty
                    <p class="text-info text-center">Animal Sem Imagens</p>
                @endforelse
            </div>

            <x-input name="description" label="Descrição" :value="$animal->description"/>

            <x-input name="size" label="Tamanho" type="number" :value="$animal->size"/>
            <x-input name="weight" label="Peso" type="number" :value="$animal->weight"/>


            <x-select class="mb-4" name="status_id" :collection="$status" label="Status de Operação"
                      :value="$animal->status->id"/>

            <x-input name="images[]" type="file" label="Imagens" :required="false"/>

            <button type="submit" class="btn btn-primary">Editar</button>
        </form>
    </div>
@endsection
