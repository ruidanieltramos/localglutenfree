<!DOCTYPE html>
<html lang="pt-PT">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('titulo', 'LocalGlutenFree')</title>

    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <header>
        <h1>LocalGlutenFree</h1>
    </header>

    {{-- Inclui o menu de navegação --}}
    @include('partials.menu')

    <main>
        @yield('conteudo')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} LocalGlutenFree</p>
    </footer>

</body>
</html>