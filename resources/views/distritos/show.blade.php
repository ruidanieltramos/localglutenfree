@extends('layouts.app')

@section('titulo', $distrito->nome)

@section('conteudo')

    <h2>{{ $distrito->nome }}</h2>

    <h3>Estabelecimentos neste distrito</h3>

    {{-- Apresenta os estabelecimentos associados ao distrito --}}
    @forelse ($distrito->estabelecimentos as $estabelecimento)

        <article>
            <h3>
                <a href="{{ route('estabelecimentos.show', $estabelecimento) }}">
                    {{ $estabelecimento->nome }}
                </a>
            </h3>

            <p><strong>Cidade:</strong> {{ $estabelecimento->cidade }}</p>

            <p><strong>Tipo de comida:</strong> {{ $estabelecimento->tipo_comida }}</p>

            <p><strong>Preço:</strong> {{ $estabelecimento->intervalo_preco }}</p>
        </article>

    @empty

        <p>Não existem estabelecimentos registados neste distrito.</p>

    @endforelse

    <p>
        <a href="{{ route('distritos.index') }}">Voltar aos distritos</a>
    </p>

@endsection