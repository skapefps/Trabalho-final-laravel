@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="jumbotron bg-light p-5 rounded">
    <h1 class="display-4">Sistema de Gestão Laravel</h1>
    <p class="lead">Sistema completo com CRUD, upload de imagens, sessões e cookies.</p>
    <hr class="my-4">
    <p>Funcionalidades implementadas:</p>
    <ul>
        <li>✅ CRUD Completo de Produtos e Categorias</li>
        <li>✅ Upload de Imagens (PNG/JPG)</li>
        <li>✅ Gerenciamento de Sessões</li>
        <li>✅ Uso de Cookies</li>
        <li>✅ Validações de Formulário</li>
        <li>✅ Interface Responsiva com Bootstrap</li>
    </ul>
    <div class="mt-4">
        <a class="btn btn-primary btn-lg" href="/products" role="button">Ver Produtos</a>
        <a class="btn btn-success btn-lg" href="/categories" role="button">Ver Categorias</a>
    </div>
</div>
@endsection
