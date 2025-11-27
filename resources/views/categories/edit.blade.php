@extends('layouts.app')

@section('title', 'Editar Categoria')

@section('content')
<h1>Editar Categoria</h1>

<form action="/categories/{{ $category->id }}" method="POST">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $category->description) }}</textarea>
    </div>

    <button type="submit" class="btn btn-warning">Atualizar Categoria</button>
    <a href="/categories" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
