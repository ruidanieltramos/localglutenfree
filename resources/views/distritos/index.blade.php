@extends('layouts.app')

@section('titulo', 'Distritos')

@section('conteudo')

    <h2>Distritos disponíveis</h2>

    {{-- Apresenta todos os distritos registados --}}
    @forelse ($distritos as $distrito)

        <article>
            <h3>
                <a href="{{ route('distritos.show', $distrito) }}">
                    {{ $distrito->nome }}
                </a>
            </h3>
        </article>

    @empty

        <p>Não existem distritos registados.</p>

    @endforelse

@endsection