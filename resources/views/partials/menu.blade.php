{{-- Menu principal de navegação --}}
<nav>
    {{-- Ligação para a página inicial --}}
    <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'ativo' : '' }}">Início</a>

    {{-- Ligação para a listagem de estabelecimentos --}}
    <a href="{{ route('estabelecimentos.index') }}" class="{{ request()->routeIs('estabelecimentos.*') ? 'ativo' : '' }}">Estabelecimentos</a>

    {{-- Ligação para a listagem de distritos --}}
    <a href="{{ route('distritos.index') }}" class="{{ request()->routeIs('distritos.*') ? 'ativo' : '' }}">Distritos</a>
</nav>