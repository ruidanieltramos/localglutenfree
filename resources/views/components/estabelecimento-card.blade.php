@props(['estabelecimento', 'mostrarDistrito' => true])

{{-- Cartão reutilizável com a informação de um estabelecimento --}}
<article>
    <h3>
        <a href="{{ route('estabelecimentos.show', $estabelecimento) }}">
            {{ $estabelecimento->nome }}
        </a>
    </h3>

    <p><strong>Cidade:</strong> {{ $estabelecimento->cidade }}</p>

    @if ($mostrarDistrito)
        <p><strong>Distrito:</strong> {{ $estabelecimento->distrito->nome }}</p>
    @endif

    <p><strong>Tipo de comida:</strong> {{ $estabelecimento->tipo_comida }}</p>

    <p><strong>Preço:</strong> {{ $estabelecimento->intervalo_preco }}</p>
</article>