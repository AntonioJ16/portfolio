@extends('layouts.app')

@section('title', 'Política de privacidad · '.config('portfolio.name'))
@section('description', 'Qué datos guarda el formulario de contacto, para qué y cómo ejercer tus derechos.')

@section('content')
    <article class="mx-auto max-w-3xl px-6 py-14">
        <p class="font-mono text-sm font-semibold uppercase tracking-widest text-accent">RGPD</p>
        <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Política de privacidad</h1>
        <p class="mt-3 text-muted">Última actualización: 15 de diciembre de 2026.</p>

        <div class="mt-10 space-y-8 leading-relaxed">
            <section>
                <h2 class="text-xl font-semibold">Responsable</h2>
                <p class="mt-2 text-muted">
                    {{ config('portfolio.name') }}, titular de esta web.
                    @if (config('portfolio.email'))
                        Contacto: <a href="mailto:{{ config('portfolio.email') }}" class="font-medium text-accent hover:underline">{{ config('portfolio.email') }}</a>.
                    @else
                        Puedes contactar a través del formulario de contacto.
                    @endif
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Qué datos guardo y para qué</h2>
                <p class="mt-2 text-muted">
                    Cuando usas el formulario de contacto guardo tu nombre, tu email, el motivo, la empresa u organización
                    (si la indicas), tu mensaje y la fecha en que aceptaste esta política. Los uso solo para leer tu mensaje
                    y responderte. No guardo tu dirección IP en la base de datos, no envío publicidad y no cedo tus datos a nadie.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Base legal</h2>
                <p class="mt-2 text-muted">
                    Tu consentimiento, que das al marcar la casilla del formulario (artículo 6.1.a del RGPD).
                    Puedes retirarlo cuando quieras, sin que afecte a lo tratado antes.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Cuánto tiempo los conservo</h2>
                <p class="mt-2 text-muted">
                    Como máximo 12 meses desde que recibo el mensaje, o menos si me pides que los borre.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Dónde están</h2>
                <p class="mt-2 text-muted">
                    En la base de datos de esta web, en el servidor donde está alojada. El proveedor de alojamiento solo
                    guarda los datos por cuenta mía y no puede usarlos para nada más.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Tus derechos</h2>
                <p class="mt-2 text-muted">
                    Puedes pedirme el acceso, la rectificación o la supresión de tus datos, la limitación del tratamiento,
                    su portabilidad u oponerte a él, escribiendo al contacto indicado arriba. Si crees que no he atendido bien
                    tu petición, puedes reclamar ante la
                    <a href="https://www.aepd.es" target="_blank" rel="noopener noreferrer" class="font-medium text-accent hover:underline">Agencia Española de Protección de Datos<span class="sr-only"> (se abre en una pestaña nueva)</span></a>.
                </p>
            </section>

            <section>
                <h2 class="text-xl font-semibold">Cookies</h2>
                <p class="mt-2 text-muted">
                    Esta web solo usa cookies técnicas necesarias para que funcione el formulario (sesión y protección CSRF)
                    y guarda en tu navegador si prefieres el modo claro u oscuro. No uso cookies de análisis ni de publicidad.
                </p>
            </section>
        </div>

        <a href="{{ route('home') }}#contacto" class="mt-12 inline-flex items-center gap-2 font-medium text-accent hover:underline">
            <i class="fa-solid fa-arrow-left" aria-hidden="true"></i> Volver al formulario
        </a>
    </article>
@endsection
