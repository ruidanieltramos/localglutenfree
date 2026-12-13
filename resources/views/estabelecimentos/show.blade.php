@extends('layouts.app')

@section('titulo', $estabelecimento->nome)

@section('conteudo')

    <h2>{{ $estabelecimento->nome }}</h2>

    <p><strong>Cidade:</strong> {{ $estabelecimento->cidade }}</p>

    <p><strong>Distrito:</strong> {{ $estabelecimento->distrito->nome }}</p>

    <p><strong>Tipo de comida:</strong> {{ $estabelecimento->tipo_comida }}</p>

    <p><strong>Preço:</strong> {{ $estabelecimento->intervalo_preco }}</p>

    <p><strong>Morada:</strong> {{ $estabelecimento->morada }}</p>

    @if ($estabelecimento->codigo_postal)
        <p><strong>Código postal:</strong> {{ $estabelecimento->codigo_postal }}</p>
    @endif

    @if ($estabelecimento->telefone)
        <p><strong>Telefone:</strong> {{ $estabelecimento->telefone }}</p>
    @endif

    @if ($estabelecimento->preco_medio)
        <p><strong>Preço médio:</strong> {{ number_format($estabelecimento->preco_medio, 2, ',', '.') }} €</p>
    @endif

    @if ($estabelecimento->descricao)
        <p><strong>Descrição:</strong> {{ $estabelecimento->descricao }}</p>
    @endif

    <p><strong>Data de registo:</strong> {{ $estabelecimento->data_registo }}</p>

    <a href="{{ route('estabelecimentos.index') }}">Voltar aos estabelecimentos</a>

@endsection