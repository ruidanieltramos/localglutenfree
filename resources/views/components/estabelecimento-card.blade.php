@props(['estabelecimento', 'mostrarDistrito' => true])

{{-- Cartão com a informação de um estabelecimento --}}
<article class="cartao-estabelecimento">

    <div class="topo-cartao">

        <h3>
            {{ $estabelecimento->nome }}
        </h3>

        <a class="botao-detalhes"
           href="{{ route('estabelecimentos.show', $estabelecimento) }}">
            Ver Detalhes
        </a>

    </div>

    <p class="localizacao-estabelecimento">
        @if ($mostrarDistrito)
            {{ $estabelecimento->distrito->nome }} -
        @endif
        {{ $estabelecimento->cidade }}
    </p>

    <div class="linha-cartao"></div>

    <div class="informacao-cartao">
        <span>{{ $estabelecimento->tipo_comida }}</span>

        <span>
            {{ str_replace('-', '€ - ', str_replace('€', '', $estabelecimento->intervalo_preco)) }}€
        </span>
    </div>

</article>