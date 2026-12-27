<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dornelles\'s Barber')</title>
    <link rel="stylesheet" href="{{ asset('user-layout.css') }}">
</head>
<body>
    <header>
        <div id="hcontainer">
            <div id="hleft">
                <img id="logo">
                <h1>Dornelles's Barber</h1>
            </div>

            <div id="hright" class="desktop">
                <a class="hbtn" href="{{ route('home') }}">Local</a>
                <a class="hbtn" href="{{ route('home') }}">Contato</a>
            </div>
        </div>
    </header>
    
    <main>
        <nav>
            <a href="{{ route('home') }}" class="btn-hamb">Início</a>
            <a href="{{ route('home') }}" class="btn-hamb">Agendamentos</a>
            <a href="{{ route('home') }}" class="btn-hamb">Meu perfil</a>
        </nav>
        <div>
            @yield('content')
        </div>
    </main>
</body>
</html>