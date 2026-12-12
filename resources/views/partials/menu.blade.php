{{-- Menu principal de navegação --}}
<nav>
    {{-- Ligação para a página inicial --}}
    <a href="{{ route('inicio') }}" class="{{ request()->routeIs('inicio') ? 'ativo' : '' }}">Início</a>

    {{-- Estas ligações serão associadas às respetivas rotas mais tarde --}}
    <a href="#">Estabelecimentos</a>
    <a href="#">Distritos</a>
</nav>