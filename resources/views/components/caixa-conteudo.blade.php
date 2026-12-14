@props(['titulo', 'classeTitulo' => ''])

{{-- Caixa de conteúdo com título --}}
<section>
    <h2 class="{{ $classeTitulo }}">{{ $titulo }}</h2>

    {{ $slot }}
</section>