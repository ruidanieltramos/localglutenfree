@extends('layouts.app')

@section('titulo', 'Página não encontrada')

@section('conteudo')

    <h2>Erro 404 - Página não encontrada</h2>

    <p>A página que procuras não existe ou foi removida.</p>

    <p>
        <a href="{{ route('inicio') }}" class="botao-detalhes">
            Voltar à página inicial
        </a>
    </p>

@endsection