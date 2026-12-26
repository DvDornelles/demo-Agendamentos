<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dornelles\'s Barber')</title>
    <link rel="stylesheet" href="{{ asset('user.css') }}">
</head>
<body>
    <header class="topbar">
        <div class="container flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 shrink-0">
                <img src="#" alt="Logo" width="48" height="48" class="shrink-0">
                <h1 class="h2 m-0 nowrap">Dornelles's Barber</h1>
            </div>

            <div class="flex items-center gap-4 flex-wrap">
                <a class="text-muted nowrap" href="#"># Local</a>
                <a class="text-muted nowrap" href="#"># Contato</a>
            </div>
        </div>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>