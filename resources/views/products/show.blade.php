@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="row">
    <div class="col-md-6">
        @if($product->image)
            <img src="/storage/{{ $product->image }}" class="img-fluid" alt="{{ $product->name }}">
        @else
            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 300px;">
                <span class="text-muted">Sem imagem</span>
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <h1>{{ $product->name }}</h1>
        <p class="lead">{{ $product->description }}</p>
        <p><strong>Preço:</strong> R$ {{ number_format($product->price, 2, ',', '.') }}</p>
        <p><strong>Estoque:</strong> {{ $product->stock }} unidades</p>
        <p><strong>Categoria:</strong> {{ $product->category->name }}</p>
        <p><strong>Cadastrado em:</strong> {{ $product->created_at->format('d/m/Y H:i') }}</p>
        
        <div class="mt-4">
            <a href="/products/{{ $product->id }}/edit" class="btn btn-warning">Editar</a>
            <form action="/products/{{ $product->id }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
            </form>
            <a href="/products" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>
@endsection
