@extends('layouts.app')

@section('titulo', $estabelecimento->nome)

@section('conteudo')

    {{-- Navegação entre Estabelecimentos e Estabelecimento selecionado --}}
    <div class="caminho-detalhes">

        <a href="{{ route('estabelecimentos.index') }}" class="botao-caminho">
            Estabelecimentos
        </a>

        <span class="separador-caminho">›</span>

        <span class="estabelecimento-atual">
            {{ $estabelecimento->nome }}
        </span>

    </div>

    {{-- Cartões com os detalhes do Estabelecimento --}}
    <div class="grelha-detalhes">

        {{-- Primeiro cartão --}}
        <section class="cartao-detalhes">

            <p>
                <strong>Nome:</strong>
                {{ $estabelecimento->nome }}
            </p>

            <p>
                <strong>Tipo de Comida:</strong>
                {{ $estabelecimento->tipo_comida }}
            </p>

            <p>
                <strong>Preço Médio:</strong>

                @if ($estabelecimento->preco_medio)
                    {{ number_format($estabelecimento->preco_medio, 2, ',', '.') }} €
                @else
                    Não disponível
                @endif
            </p>

            <p>
                <strong>Telefone:</strong>
                {{ $estabelecimento->telefone ?: 'Não disponível' }}
            </p>

        </section>

        {{-- Segundo cartão --}}
        <section class="cartao-detalhes">

            <p>
                <strong>Morada:</strong>
                {{ $estabelecimento->morada }}
            </p>

            <p>
                <strong>Código Postal:</strong>
                {{ $estabelecimento->codigo_postal ?: 'Não disponível' }}
            </p>

            <p>
                <strong>Distrito:</strong>
                {{ $estabelecimento->distrito->nome }}
            </p>

            <p>
                <strong>Freguesia:</strong>
                {{ $estabelecimento->cidade }}
            </p>

        </section>

        {{-- Terceiro cartão --}}
        <section class="cartao-detalhes">

            <p>
                <strong>Descrição:</strong>
                {{ $estabelecimento->descricao ?: 'Não disponível' }}
            </p>

            <p>
                <strong>Data de Registo:</strong>

                @if ($estabelecimento->data_registo)
                    {{ \Carbon\Carbon::parse($estabelecimento->data_registo)->format('d/m/Y') }}
                @else
                    Não disponível
                @endif
            </p>

        </section>

    </div>

@endsection