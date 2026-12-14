<div class="links-navbar">

    {{-- Link para a página inicial --}}
    <a href="{{ route('inicio') }}"
       class="{{ request()->routeIs('inicio') ? 'ativo' : '' }}">
        Início</a>

    {{-- Link para a lista de estabelecimentos --}}
    <a href="{{ route('estabelecimentos.index') }}"
       class="{{ request()->routeIs('estabelecimentos.*') ? 'ativo' : '' }}">
        Estabelecimentos</a>

    {{-- Link para a lista de distritos --}}
    <a href="{{ route('distritos.index') }}"
       class="{{ request()->routeIs('distritos.*') ? 'ativo' : '' }}">
        Distritos</a>

</div>