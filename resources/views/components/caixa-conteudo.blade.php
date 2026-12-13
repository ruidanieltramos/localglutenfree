@props(['titulo'])

{{-- Caixa reutilizável para apresentar conteúdo com um título --}}
<section>
    <h2>{{ $titulo }}</h2>

    {{ $slot }}
</section>