@extends('layouts.app')

@section('title', 'Editar Produto')

@section('content')
<h1>Editar Produto</h1>

<form action="/products/{{ $product->id }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="mb-3">
        <label for="name" class="form-label">Nome</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $product->name) }}" required>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Descrição</label>
        <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $product->description) }}</textarea>
    </div>

    <div class="mb-3">
        <label for="price" class="form-label">Preço</label>
        <input type="number" step="0.01" class="form-control" id="price" name="price" value="{{ old('price', $product->price) }}" required>
    </div>

    <div class="mb-3">
        <label for="stock" class="form-label">Estoque</label>
        <input type="number" class="form-control" id="stock" name="stock" value="{{ old('stock', $product->stock) }}" required>
    </div>

    <div class="mb-3">
        <label for="category_id" class="form-label">Categoria</label>
        <select class="form-control" id="category_id" name="category_id" required>
            <option value="">Selecione uma categoria</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ $product->category_id == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="image" class="form-label">Imagem (PNG ou JPG)</label>
        <input type="file" class="form-control" id="image" name="image" accept=".png,.jpg,.jpeg">
        @if($product->image)
            <div class="mt-2">
                <img src="/storage/{{ $product->image }}" alt="Imagem atual" width="100">
                <p class="text-muted">Imagem atual</p>
            </div>
        @endif
    </div>

    <button type="submit" class="btn btn-warning">Atualizar Produto</button>
    <a href="/products" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
