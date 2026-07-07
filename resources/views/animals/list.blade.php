@extends('layouts.app')
@section('title', 'Listagem de Animais')

@section('content')
    <nav class="navbar navbar-expand-md navbar-dark bg-dark">
        <div class="container-fluid"><a class="navbar-brand" href="{{ route('animal.index') }}">ZooSystem Management</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse"
                    aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation"><span
                    class="navbar-toggler-icon"></span></button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <ul class="navbar-nav me-auto mb-2 mb-md-0">
                    <li class="nav-item">
                        <a class="btn btn-primary" aria-current="page" href="{{ route('animal.create') }}">Novo
                            Animal</a>
                    </li>
                </ul>
                <form class="d-flex align-items-center justify-content-center gap-2" role="search"
                      action="{{ route('animal.index') }}" method="get">
                    @csrf
                    <x-select name="category" :collection="$categories" label="Categoria"/>
                    <x-select name="risk" :collection="$risks" label="Risco de Extinção"/>
                    <x-select name="status" :collection="$status" label="Status de Operação"/>

                    <input type="search" name="filter" class="form-control" placeholder="Nome e/ou Nome Científico">
                    <button class="btn btn-outline-success" type="submit">Filtrar</button>
                </form>
            </div>
        </div>
    </nav>
    <div class="container my-4">
        @if(session('message'))
            <p class="text-info">{{ session('message') }}</p>
        @endif
        <table class="table table-responsive">
            <thead>
            <tr>
                <th scope="col">Nome</th>
                <th scope="col">Nome Científico</th>
                <th scope="col">Quantidade de Visitas</th>
                <th scope="col">Categoria</th>
                <th scope="col">Status de Operação</th>
                <th scope="col">Risco de Extinção</th>
                <th scope="col">Ações</th>
            </tr>
            </thead>
            <tbody>
            @forelse($animals as $animal)
                <tr>
                    <th scope="row">{{ $animal->name }}</th>
                    <td>{{ $animal->scientific_name }}</td>
                    <td id="visits-count-{{ $animal->id }}">{{ $animal->visits }}</td>
                    <td>{{ $animal->category->name }}</td>
                    <td>{{ $animal->status->name }}</td>
                    <td>
                        <p style="background-color: {{ $animal->getExtinctionRiskColor() }}; padding: 5px; border-radius: 5px">{{ $animal->extinctionRisk->name }}</p>
                    </td>
                    <td>
                        <div class="buttons d-flex align-items-center justify-content-center gap-2">
                            <button class="btn btn-info btn-details"
                                    data-bs-toggle="modal"
                                    data-bs-target="#details-{{ $animal->id }}"
                                    data-url="{{ route('animal.increment', $animal->id) }}"
                                    data-id="{{ $animal->id }}"
                            >
                                Detalhes
                            </button>
                            <a href="{{ route('animal.edit', $animal->id) }}" class="btn btn-warning">Editar</a>
                            <button class="btn btn-danger" data-bs-toggle="modal"
                                    data-bs-target="#delete-{{ $animal->id }}">Deletar
                            </button>
                        </div>
                    </td>
                </tr>
            @empty
                <p>Sem Animais Cadastrados</p>
            @endforelse
            </tbody>
        </table>
        @foreach($animals as $animal)
            <div class="modal fade" id="details-{{ $animal->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h1 class="modal-title fs-5" id="exampleModalLabel">{{ $animal->name }}</h1>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body d-flex align-items-center justify-content-center w-100">
                            <div class="card" style="width: 100%;">
                                <div id="carousel-{{$animal->id}}" class="carousel slide">
                                    <div class="carousel-inner w-100 h-50">
                                        {{--<div class="carousel-item active">
                                            <img src="..." class="d-block w-100" alt="...">
                                        </div>--}}
                                        @forelse($animal->pictures as $picture)
                                            <div class="carousel-item {{ $loop->first ? 'active' : '' }} w-100 h-50">
                                                <img class="object-fit-cover d-block w-100 h-100"
                                                     src="{{ asset("animals/$picture->filepath") }}"
                                                     alt="Imagem do Animal {{ $animal->name }}">
                                            </div>
                                        @empty
                                            <p class="text-info text-center">Animal sem imagens cadastradas</p>
                                        @endforelse

                                    </div>
                                    <button class="carousel-control-prev" type="button"
                                            data-bs-target="#carousel-{{$animal->id}}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Previous</span>
                                    </button>
                                    <button class="carousel-control-next" type="button"
                                            data-bs-target="#carousel-{{$animal->id}}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                        <span class="visually-hidden">Next</span>
                                    </button>
                                </div>
                                <div class="card-body">
                                    <h5 class="card-title">Nome: {{ $animal->name }}</h5>
                                    <p class="card-text">Nome Científico: {{ $animal->scientific_name }}</p>
                                    <p class="card-text">Descrição: {{ $animal->description }}</p>
                                    <p class="card-text">Tamanho: {{ $animal->size }}</p>
                                    <p class="card-text">Peso: {{ $animal->weight }}</p>
                                    <p class="card-text">Classificação Alimentar: {{ $animal->feedClass->name }}</p>
                                    <p class="card-text">Categoria: {{ $animal->category->name }}</p>
                                    <p class="card-text">Risco de Extinção: {{ $animal->extinctionRisk->name }}</p>
                                    <p class="card-text">Status: {{ $animal->status->name }}</p>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Fechar</button>
                            <a href="{{ route('animal.edit', $animal->id) }}" type="button" class="btn btn-warning">Editar</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal fade" id="delete-{{ $animal->id }}" tabindex="-1" aria-labelledby="exampleModalLabel"
                 aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content rounded-4 shadow">
                        <div class="modal-header border-bottom-0 bg-danger"><h2 class="modal-title fs-5 text-white">
                                Confirmar
                                Exclusão</h2>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body mt-2 d-flex align-items-center justify-content-center">
                            <p>Deseja Realmente Deletar o Animal: {{ $animal->name }}?</p>
                        </div>
                        <div class="modal-footer flex-column align-items-stretch w-100 gap-2 pb-3 border-top-0">
                            <form action="{{ route('animal.destroy', $animal->id) }}" class="w-100" method="post">
                                @method('DELETE')
                                @csrf
                                <button type="submit" class="btn btn-lg btn-danger w-100">Deletar</button>
                            </form>
                            <button type="button" class="btn btn-lg btn-secondary" data-bs-dismiss="modal">Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('.btn-details').forEach(button => {
                button.addEventListener('click', async function () {
                    const url = this.getAttribute('data-url');
                    const animalId = this.getAttribute('data-id');
                    const visitsData = document.getElementById(`visits-count-${animalId}`);

                    const res = await fetch(url, {
                        method: 'PATCH',
                    });
                    const data = await res.json();
                    if (!res.ok) {
                        throw new Error('Erro ao Incrementar');
                    }
                    visitsData.textContent = data.visits;
                });
            })
        })
    </script>
@endsection
