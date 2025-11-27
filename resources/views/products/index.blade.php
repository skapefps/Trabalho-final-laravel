@extends('layouts.app')

@section('title', 'Produtos')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Produtos</h1>
    <a href="/products/create" class="btn btn-primary">Novo Produto</a>
</div>

@if($products->count() > 0)
    <div class="row">
        @foreach($products as $product)
        <div class="col-md-4 mb-4">
            <div class="card">
                @if($product->image)
                    <img src="/storage/{{ $product->image }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                @else
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                        <span class="text-muted">Sem imagem</span>
                    </div>
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $product->name }}</h5>
                    <p class="card-text">{{ Str::limit($product->description, 100) }}</p>
                    <p class="card-text"><strong>R$ {{ number_format($product->price, 2, ',', '.') }}</strong></p>
                    <p class="card-text">Estoque: {{ $product->stock }}</p>
                    <p class="card-text">Categoria: {{ $product->category->name }}</p>
                    <div class="d-flex gap-2">
                        <a href="/products/{{ $product->id }}" class="btn btn-info btn-sm">Ver</a>
                        <a href="/products/{{ $product->id }}/edit" class="btn btn-warning btn-sm">Editar</a>
                        <form action="/products/{{ $product->id }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Tem certeza?')">Excluir</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
@else
    <div class="alert alert-info">Nenhum produto cadastrado.</div>
@endif
@endsection
