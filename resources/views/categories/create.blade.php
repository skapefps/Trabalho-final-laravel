@extends('layouts.app')

@section('title', 'Nova Categoria')

@section('content')
<h1>Nova Categoria</h1>

<form action="/categories" method="POST">
    @csrf
    
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
    </div>

    <button type="submit" class="btn btn-success">Criar Categoria</button>
    <a href="/categories" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
