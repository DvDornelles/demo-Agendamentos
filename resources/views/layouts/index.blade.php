<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dornelles\'s Barber')</title>
    <link rel="stylesheet" href="{{ asset('user-layout.css') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Londrina+Shadow&family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet">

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
    
    <main id="main">
        <div id="main-container">
            @yield('content')
        </div>
        <nav class="desktop" id="hamburguer">
            <a href="{{ route('home') }}" class="btn-hamb">Início</a>
            <a href="{{ route('home') }}" class="btn-hamb">Agendamentos</a>
            <a href="{{ route('home') }}" class="btn-hamb">Meu perfil</a>
        </nav>
        <button id="toggle-hamburguer" class="mobile" onclick="toggleHamburguer()">></button>
    </main>
    <script>
        function toggleHamburguer() {
            document.getElementById('hamburguer').classList.toggle('desktop');
        }
    </script>
</body>
</html>