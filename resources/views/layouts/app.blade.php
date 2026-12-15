<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', config('portfolio.name'))</title>
    <meta name="description" content="@yield('description', config('portfolio.tagline'))">
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('title', config('portfolio.name'))">
    <meta property="og:description" content="@yield('description', config('portfolio.tagline'))">
    <meta property="og:url" content="{{ url()->current() }}">

    <meta name="theme-color" content="#ffffff" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0a0b12" media="(prefers-color-scheme: dark)">

    {{-- Marca "js" y aplica el modo guardado (o el del sistema) antes de pintar, para evitar parpadeos --}}
    <script>
        (function () {
            document.documentElement.classList.add('js');

            try {
                var saved = localStorage.getItem('theme');
                var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
                document.documentElement.classList.toggle('dark', dark);
            } catch (e) {}
        })();
    </script>

    @fonts
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-page font-sans text-ink antialiased">
    <div class="scroll-progress" aria-hidden="true"></div>

    <a href="#contenido" class="sr-only focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-accent focus:px-4 focus:py-2 focus:text-on-accent">
        Saltar al contenido
    </a>

    <header class="sticky top-0 z-40 border-b border-line bg-page/80 backdrop-blur">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-4 px-6 py-3">
            <a href="{{ route('home') }}" class="font-semibold tracking-tight">{{ config('portfolio.name') }}</a>

            <div class="flex items-center gap-2">
                <nav aria-label="Principal" class="hidden items-center gap-1 md:flex">
                    <a href="{{ route('home') }}#sobre-mi" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-surface hover:text-ink">Sobre mí</a>
                    <a href="{{ route('home') }}#stack" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-surface hover:text-ink">Herramientas</a>
                    <a href="{{ route('home') }}#proyectos" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-surface hover:text-ink">Proyectos</a>
                    <a href="{{ route('home') }}#contacto" class="rounded-lg px-3 py-2 text-sm font-medium text-muted transition hover:bg-surface hover:text-ink">Contacto</a>
                    <a href="{{ route('privacidad') }}" class="font-medium hover:text-ink hover:underline">Privacidad</a>
                </nav>

                <button id="theme-toggle" type="button" aria-label="Modo oscuro" aria-pressed="false"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-line text-ink transition hover:bg-surface">
                    <span class="dark:hidden"><i class="fa-solid fa-moon" aria-hidden="true"></i></span>
                    <span class="hidden dark:inline"><i class="fa-solid fa-sun" aria-hidden="true"></i></span>
                </button>
            </div>
        </div>
    </header>

    <main id="contenido">
        @yield('content')
    </main>

    <footer class="glow-top relative bg-surface">
        <div class="mx-auto flex max-w-5xl flex-col items-center justify-between gap-3 px-6 py-8 text-sm text-muted sm:flex-row">
            <p>&copy; {{ date('Y') }} {{ config('portfolio.name') }}</p>
            <p class="font-mono">Hecho con Laravel · Tailwind · MariaDB</p>
            <a href="#contenido" class="inline-flex items-center gap-2 font-medium text-accent hover:underline">
                Volver arriba <i class="fa-solid fa-arrow-up" aria-hidden="true"></i>
            </a>
        </div>
    </footer>
</body>
</html>
