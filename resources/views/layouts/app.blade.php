<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo') | LocalGlutenFree</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    {{-- Barra de navegação com o logo e as opções de navegação --}}
    <nav>
        <div class="conteudo-navbar">

            <img
                src="{{ asset('images/localglutenfree-logo.png') }}"
                alt="LocalGlutenFree"
                class="logo-navbar"
            >

            @include('partials.menu')

        </div>
    </nav>

    {{-- Conteúdo principal --}}
    <main>
        @yield('conteudo')
    </main>

    {{-- Rodapé --}}
    @include('partials.rodape')

</body>
</html>