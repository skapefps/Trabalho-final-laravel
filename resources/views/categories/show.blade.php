@extends('layouts.app')

@section('title', $category->name)

@section('content')
<div class="card">
    <div class="card-body">
        <h1 class="card-title">{{ $category->name }}</h1>
        <p class="card-text">{{ $category->description ?? 'Sem descrição' }}</p>
        <p class="card-text"><strong>Produtos nesta categoria:</strong> {{ $category->products->count() }}</p>
        
        @if($category->products->count() > 0)
        <h5>Produtos:</h5>
        <ul class="list-group">
            @foreach($category->products as $product)
            <li class="list-group-item">
                <a href="/products/{{ $product->id }}">{{ $product->name }}</a>
                - R$ {{ number_format($product->price, 2, ',', '.') }}
            </li>
            @endforeach
        </ul>
        @endif

        <div class="mt-4">
            <a href="/categories/{{ $category->id }}/edit" class="btn btn-warning">Editar</a>
            <form action="/categories/{{ $category->id }}" method="POST" class="d-inline">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger" onclick="return confirm('Tem certeza que deseja excluir?')">Excluir</button>
            </form>
            <a href="/categories" class="btn btn-secondary">Voltar</a>
        </div>
    </div>
</div>
@endsection
