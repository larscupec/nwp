<!DOCTYPE html>
<html lang="hr">
    <head>
        <meta charset="utf-8">
        <title>Projekti</title>
        <!-- CSS i JavaScript -->
    </head>
    <body>
        <header style="display: flex; align-items: center; gap: 10px;">
            @auth
            <p>Prijavljeni ste kao {{ auth()->user()->name }}</p>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                <button type="submit">Odjavite se</button>
            </form>
            @endauth
        </header>
        <main>
            @yield('content')
        </main>
        <footer>
            <p>© 2026 Claude Code</p>
        </footer>
    </body>
</html>