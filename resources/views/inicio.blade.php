@extends('layouts.app')

@section('titulo', 'Início')

@section('conteudo')

    {{-- Apresentação da página inicial --}}
    <div class="apresentacao-inicio">

        <img
            src="{{ asset('images/localglutenfree-logo.png') }}"
            alt="Logótipo LocalGlutenFree"
            class="logo-inicio"
        >

        <p class="mensagem-inicio">
            Descobre estabelecimentos com opções sem glúten,
            certificados pela Associação Portuguesa de Celíacos!
        </p>

    </div>

    {{-- Cartões de acesso às principais secções --}}
    <section class="destaques-inicio">

        <div class="cartoes-inicio">

            {{-- Cartão de estabelecimentos --}}
            <article class="cartao-estabelecimento cartao-inicio">

                <div class="topo-cartao">

                    <h3>Estabelecimentos</h3>

                    <a class="botao-detalhes"
                       href="{{ route('estabelecimentos.index') }}">
                        Ver Mais
                    </a>

                </div>

                <div class="linha-cartao"></div>

                <p>
                    Em busca de uma refeição segura para celíacos?
                    Descobre quais os estabelecimentos certificados!
                </p>

            </article>

            {{-- Cartão de distritos --}}
            <article class="cartao-estabelecimento cartao-inicio">

                <div class="topo-cartao">

                    <h3>Distritos</h3>

                    <a class="botao-detalhes"
                       href="{{ route('distritos.index') }}">
                        Ver Mais
                    </a>

                </div>

                <div class="linha-cartao"></div>

                <p>
                    Resides ou pretendes visitar algum distrito?
                    Explora as tuas opções!
                </p>

            </article>

        </div>

    </section>

@endsection