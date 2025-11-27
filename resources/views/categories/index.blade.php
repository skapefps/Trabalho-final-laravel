@extends('layouts.app')

@section('title', 'Categorias')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Categorias</h1>
    <a href="/categories/create" class="btn btn-primary">Nova Categoria</a>
</div>

@if($categories->count() > 0)
    <div class="list-group">
        @foreach($categories as $category)
        <div class="list-group-item d-flex justify-content-between align-items-center">
            <div>
                <h5 class="mb-1">{{ $category->name }}</h5>
                <p class="mb-1">{{ $category->description ?? 'Sem descrição' }}</p>
                <small>Produtos: {{ $category->products->count() }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="/categories/{{ $category->id }}" class="btn btn-info btn-sm">Ver</a>
                <a href="/categories/{{ $category->id }}/edit" class="btn btn-warning btn-sm">Editar</a>
                <form action="/categories/{{ $category->id }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info">Nenhuma categoria cadastrada.</div>
@endif
@endsection
