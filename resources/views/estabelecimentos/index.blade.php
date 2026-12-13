@extends('layouts.app')

@section('titulo', 'Estabelecimentos')

@section('conteudo')

    <h2>Estabelecimentos sem glúten</h2>

    {{-- Formulário para filtrar os estabelecimentos por distrito --}}
    <form method="GET" action="{{ route('estabelecimentos.index') }}">

        <label for="distrito">Filtrar por distrito:</label>

        <select name="distrito" id="distrito">
            <option value="">Todos os distritos</option>

            @foreach ($distritos as $distrito)
                <option value="{{ $distrito->slug }}"
                    {{ request('distrito') == $distrito->slug ? 'selected' : '' }}>
                    {{ $distrito->nome }}
                </option>
            @endforeach
        </select>

        <button type="submit">Filtrar</button>

    </form>

    {{-- Apresenta os estabelecimentos encontrados --}}
    @forelse ($estabelecimentos as $estabelecimento)

        <article>
            <h3><a href="{{ route('estabelecimentos.show', $estabelecimento) }}">{{ $estabelecimento->nome }}</a></h3>

            <p><strong>Cidade:</strong> {{ $estabelecimento->cidade }}</p>

            <p><strong>Distrito:</strong> {{ $estabelecimento->distrito->nome }}</p>

            <p><strong>Tipo de comida:</strong> {{ $estabelecimento->tipo_comida }}</p>

            <p><strong>Preço:</strong> {{ $estabelecimento->intervalo_preco }}</p>
        </article>

    @empty

        <p>Não foram encontrados estabelecimentos para este distrito.</p>

    @endforelse

@endsection