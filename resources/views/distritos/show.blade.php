@extends('layouts.app')

@section('titulo', $distrito->nome)

@section('conteudo')

    <h2>{{ $distrito->nome }}</h2>

    <h3>Estabelecimentos neste distrito</h3>

    {{-- Apresenta os estabelecimentos através do componente reutilizável --}}
    @forelse ($distrito->estabelecimentos as $estabelecimento)

        <x-estabelecimento-card
            :estabelecimento="$estabelecimento"
            :mostrar-distrito="false"
        />

    @empty

        <p>Não existem estabelecimentos registados neste distrito.</p>

    @endforelse

    <p>
        <a href="{{ route('distritos.index') }}">Voltar aos distritos</a>
    </p>

@endsection