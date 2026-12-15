@extends('layouts.app')

@section('title', config('portfolio.name') . ' · ' . config('portfolio.role'))

@section('content')
    @php
        // $stack (grupos de habilidades) y $proyectos llegan desde HomeController
        $destacados = $proyectos->where('featured', true);
        $otros = $proyectos->where('featured', false);
        $totalTecnologias = $stack->sum(fn ($grupo) => $grupo->skills->count());
        $aprendiendo = $stack->firstWhere('slug', 'aprendiendo');
        $chips = $stack->flatMap(fn ($grupo) => $grupo->skills->map(fn ($skill) => ['item' => $skill->name, 'tono' => $grupo->tone]));
    @endphp

    {{-- Hero --}}
    <section class="relative isolate overflow-hidden">
        <div class="hero-glow absolute inset-0 -z-10" aria-hidden="true"></div>
        <div class="hero-grid absolute inset-0 -z-10 opacity-40" aria-hidden="true"></div>
        <canvas id="hero-canvas" class="hero-canvas absolute inset-0 -z-10 h-full w-full" aria-hidden="true"></canvas>

        <div class="mx-auto grid max-w-5xl items-center gap-12 px-6 py-16 sm:py-24 lg:grid-cols-[1.1fr_0.9fr]">
            <div>
                <p class="reveal inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1 text-xs font-semibold uppercase tracking-widest text-accent">
                    <i class="fa-solid fa-terminal" aria-hidden="true"></i> {{ config('portfolio.role') }}
                </p>

                <h1 class="reveal reveal-2 mt-6 bg-linear-to-r from-accent via-violet to-pink bg-clip-text pb-2 text-4xl font-semibold leading-tight tracking-tight text-transparent sm:text-6xl">
                    {{ config('portfolio.name') }}
                </h1>

                <p class="reveal reveal-3 mt-6 max-w-xl font-mono text-base leading-relaxed text-muted sm:text-lg">
                    <span class="sr-only">{{ config('portfolio.tagline') }}</span>
                    <span aria-hidden="true"><span class="text-accent">&gt;</span> <span data-typing>{{ config('portfolio.tagline') }}</span></span>
                </p>

                <ul class="reveal reveal-3 mt-10 flex flex-wrap gap-3">
                    @if (config('portfolio.github'))
                        <li>
                            <a href="{{ config('portfolio.github') }}"
                                class="inline-flex items-center gap-2 rounded-lg bg-linear-to-r from-accent to-violet px-5 py-3 text-sm font-medium text-on-accent shadow-lg shadow-accent/30 transition hover:-translate-y-0.5 hover:opacity-90">
                                <i class="fa-brands fa-github" aria-hidden="true"></i> GitHub
                            </a>
                        </li>
                    @endif

                    @if (config('portfolio.linkedin'))
                        <li>
                            <a href="{{ config('portfolio.linkedin') }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-line bg-page px-5 py-3 text-sm font-medium transition hover:-translate-y-0.5 hover:border-accent hover:bg-surface">
                                <i class="fa-brands fa-linkedin text-accent" aria-hidden="true"></i> LinkedIn
                            </a>
                        </li>
                    @endif

                    @if (config('portfolio.email'))
                        <li>
                            <a href="mailto:{{ config('portfolio.email') }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-line bg-page px-5 py-3 text-sm font-medium transition hover:-translate-y-0.5 hover:border-pink hover:bg-surface">
                                <i class="fa-solid fa-envelope text-pink" aria-hidden="true"></i> Email
                            </a>
                        </li>
                    @endif
                </ul>
            </div>

            {{-- Tarjeta decorativa: la misma información está en la sección "Herramientas" --}}
            <div class="reveal reveal-3 overflow-hidden rounded-2xl border border-line bg-surface shadow-2xl shadow-violet/15" aria-hidden="true">
                <div class="flex items-center gap-2 border-b border-line px-4 py-3">
                    <span class="h-3 w-3 rounded-full bg-[#ff5f57]"></span>
                    <span class="h-3 w-3 rounded-full bg-[#febc2e]"></span>
                    <span class="h-3 w-3 rounded-full bg-[#28c840]"></span>
                    <span class="ml-3 font-mono text-xs text-muted">stack.config</span>
                </div>

                <div class="space-y-1 overflow-x-auto p-5 font-mono text-sm leading-7">
                    <div class="text-muted">// lo que uso y lo que estoy aprendiendo</div>
                    @foreach ($stack as $grupo)
                        <div data-tone="{{ $grupo->tone }}" class="reveal whitespace-nowrap" @style(['animation-delay: ' . (500 + $loop->index * 110) . 'ms'])>
                            <span class="tone-text">{{ $grupo->slug }}</span>
                            <span class="text-muted">=</span>
                            <span>[{{ $grupo->skills->pluck('name')->implode(', ') }}]</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <div class="fade" style="--from: var(--c-page); --to: var(--band-about)" aria-hidden="true"></div>

    {{-- Sobre mí --}}
    <section id="sobre-mi" class="band band-about" aria-labelledby="sobre-mi-titulo">
        <div class="on-scroll mx-auto grid max-w-5xl gap-10 px-6 py-14 lg:grid-cols-[1fr_2fr]">
            <div>
                <x-section-heading num="01" eyebrow="Quién soy" title="Sobre mí" id="sobre-mi-titulo" />

                <dl class="mt-8 grid grid-cols-2 gap-3">
                    <div class="rounded-xl border border-line bg-page/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-widest text-muted">Tecnologías</dt>
                        <dd class="mt-1 text-3xl font-semibold text-accent">{{ $totalTecnologias }}</dd>
                    </div>
                    <div class="rounded-xl border border-line bg-page/70 p-4">
                        <dt class="text-xs font-semibold uppercase tracking-widest text-muted">Áreas</dt>
                        <dd class="mt-1 text-3xl font-semibold text-accent">{{ $stack->count() }}</dd>
                    </div>
                </dl>

                @if ($aprendiendo)
                    <div class="mt-6" data-tone="{{ $aprendiendo->tone }}">
                        <h3 class="text-xs font-semibold uppercase tracking-widest text-muted">Aprendiendo ahora</h3>
                        <ul class="mt-3 flex flex-wrap gap-2">
                            @foreach ($aprendiendo->skills->pluck('name') as $item)
                                <li class="tone-chip rounded-full px-3 py-1 text-sm text-ink">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div class="relative space-y-5 pl-6 text-lg leading-relaxed text-muted before:absolute before:bottom-1 before:left-0 before:top-1 before:w-0.5 before:rounded-full before:bg-linear-to-b before:from-accent before:via-violet before:to-pink [&>p:first-of-type]:text-xl [&>p:first-of-type]:text-ink">
                @foreach (config('portfolio.about') as $parrafo)
                    <p>{{ $parrafo }}</p>
                @endforeach
            </div>
        </div>
    </section>

    <div class="fade" style="--from: var(--band-about); --to: var(--band-stack)" aria-hidden="true"></div>

    {{-- Herramientas --}}
    <section id="stack" class="band band-stack" aria-labelledby="stack-titulo">
        <div class="on-scroll mx-auto max-w-5xl px-6 pt-14">
            <x-section-heading num="02" eyebrow="Stack" title="Herramientas" id="stack-titulo" />
        </div>

        {{-- Cinta decorativa: las mismas tecnologías están listadas en las tarjetas --}}
        <div class="marquee mt-10" aria-hidden="true">
            <div class="marquee-track">
                @for ($copia = 0; $copia < 2; $copia++)
                    <ul class="flex shrink-0 gap-3 pr-3">
                        @foreach ($chips as $chip)
                            <li data-tone="{{ $chip['tono'] }}" class="tone-chip rounded-full px-4 py-2 font-mono text-sm text-ink">{{ $chip['item'] }}</li>
                        @endforeach
                    </ul>
                @endfor
            </div>
        </div>

        <div class="on-scroll mx-auto max-w-5xl px-6 pb-14">
            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($stack as $grupo)
                    <article data-tone="{{ $grupo->tone }}" class="tone-card rounded-2xl bg-page p-6">
                        <span class="tone-icon inline-flex h-11 w-11 items-center justify-center rounded-xl">
                            <i class="{{ $grupo->icon }}" aria-hidden="true"></i>
                        </span>

                        <h3 class="mt-4 text-lg font-semibold">{{ $grupo->title }}</h3>

                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($grupo->skills->pluck('name') as $item)
                                <li class="tone-chip rounded-full px-3 py-1 text-sm text-ink">{{ $item }}</li>
                            @endforeach
                        </ul>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <div class="fade" style="--from: var(--band-stack); --to: var(--band-projects)" aria-hidden="true"></div>

    {{-- Proyectos --}}
    <section id="proyectos" class="band band-projects" aria-labelledby="proyectos-titulo">
        <div class="on-scroll mx-auto max-w-5xl px-6 py-14">
            <x-section-heading num="03" eyebrow="Trabajo" title="Proyectos" id="proyectos-titulo" />

            @if ($destacados->isNotEmpty())
                <div class="mt-10 space-y-5">
                    @foreach ($destacados as $proyecto)
                        <article data-tone="{{ $proyecto->tone }}" class="tone-card grid gap-8 rounded-2xl bg-page p-6 sm:p-8 lg:grid-cols-[1.2fr_0.8fr]">
                            <div class="flex flex-col">
                                <div class="flex items-center gap-3">
                                    <span class="tone-icon inline-flex h-12 w-12 items-center justify-center rounded-xl">
                                        <i class="{{ $proyecto->icon }}" aria-hidden="true"></i>
                                    </span>
                                    <span class="tone-chip rounded-full px-3 py-1 font-mono text-xs font-semibold uppercase tracking-widest text-ink">Destacado</span>
                                </div>

                                <h3 class="mt-5 text-2xl font-semibold tracking-tight">{{ $proyecto->title }}</h3>
                                <p class="mt-3 leading-relaxed text-muted">{{ $proyecto->description }}</p>

                                <ul class="mt-4 flex flex-wrap gap-2">
                                    @foreach ($proyecto->technologies ?? [] as $tecnologia)
                                        <li class="tone-chip rounded-full px-3 py-1 text-sm text-ink">{{ $tecnologia }}</li>
                                    @endforeach
                                </ul>

                                <div class="mt-auto flex flex-wrap gap-5 pt-6 text-sm font-medium">
                                    @if ($proyecto->repo_url)
                                        <a href="{{ $proyecto->repo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-accent hover:underline">
                                            <i class="fa-brands fa-github" aria-hidden="true"></i> Código<span class="sr-only"> (se abre en una pestaña nueva)</span>
                                        </a>
                                    @endif

                                    @if ($proyecto->demo_url)
                                        <a href="{{ $proyecto->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-accent hover:underline">
                                            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Demo<span class="sr-only"> (se abre en una pestaña nueva)</span>
                                        </a>
                                    @endif
                                </div>
                            </div>

                            @if (! empty($proyecto->steps))
                                <div>
                                    <h4 class="font-mono text-xs font-semibold uppercase tracking-widest text-muted">Pipeline</h4>
                                    <ol class="mt-4 space-y-3">
                                        @foreach ($proyecto->steps as $paso)
                                            <li class="flex items-center gap-3 rounded-xl border border-line bg-surface px-4 py-3 font-mono text-sm">
                                                <span class="tone-text font-semibold">0{{ $loop->iteration }}</span>
                                                <span>{{ $paso }}</span>
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endif
                        </article>
                    @endforeach
                </div>
            @endif

            <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-3 {{ $destacados->isEmpty() ? 'mt-10' : '' }}">
                @foreach ($otros as $proyecto)
                    <article data-tone="{{ $proyecto->tone }}" class="tone-card flex flex-col rounded-2xl bg-page p-6">
                        <span class="tone-icon inline-flex h-11 w-11 items-center justify-center rounded-xl">
                            <i class="{{ $proyecto->icon }}" aria-hidden="true"></i>
                        </span>

                        <h3 class="mt-4 text-lg font-semibold">{{ $proyecto->title }}</h3>
                        <p class="mt-2 leading-relaxed text-muted">{{ $proyecto->description }}</p>

                        <ul class="mt-4 flex flex-wrap gap-2">
                            @foreach ($proyecto->technologies ?? [] as $tecnologia)
                                <li class="tone-chip rounded-full px-3 py-1 text-sm text-ink">{{ $tecnologia }}</li>
                            @endforeach
                        </ul>

                        <div class="mt-auto flex flex-wrap gap-5 pt-6 text-sm font-medium">
                            @if ($proyecto->repo_url)
                                <a href="{{ $proyecto->repo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-accent hover:underline">
                                    <i class="fa-brands fa-github" aria-hidden="true"></i> Código<span class="sr-only"> (se abre en una pestaña nueva)</span>
                                </a>
                            @endif

                            @if ($proyecto->demo_url)
                                <a href="{{ $proyecto->demo_url }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 text-accent hover:underline">
                                    <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> Demo<span class="sr-only"> (se abre en una pestaña nueva)</span>
                                </a>
                            @endif
                        </div>
                    </article>
                @endforeach

                @if (config('portfolio.github'))
                    <a href="{{ config('portfolio.github') }}" target="_blank" rel="noopener noreferrer"
                        @class([
                            'flex min-h-32 flex-col items-center justify-center gap-3 rounded-2xl border-2 border-dashed border-line p-6 text-center text-muted transition hover:border-accent hover:text-ink',
                            'sm:col-span-2 lg:col-span-3' => $otros->isEmpty(),
                        ])>
                        <i class="fa-brands fa-github text-3xl" aria-hidden="true"></i>
                        <span class="font-medium">Más proyectos en GitHub<span class="sr-only"> (se abre en una pestaña nueva)</span></span>
                    </a>
                @endif
            </div>
        </div>
    </section>

    <div class="fade" style="--from: var(--band-projects); --to: var(--band-contact)" aria-hidden="true"></div>

    {{-- Contacto --}}
    <section id="contacto" class="band band-contact" aria-labelledby="contacto-titulo">
        <div class="on-scroll mx-auto max-w-5xl px-6 py-14">
            <x-section-heading num="04" eyebrow="Hablemos" title="Contacto" id="contacto-titulo" />

            <div class="mt-10 grid items-stretch gap-8 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="rounded-3xl bg-linear-to-r from-accent via-violet to-pink p-px">
                    <div class="relative h-full rounded-[1.4375rem] bg-page p-8">
                        @if (config('portfolio.disponibilidad'))
                            <p class="inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1 text-sm font-medium">
                                <span class="relative flex h-2.5 w-2.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-teal opacity-75 motion-reduce:animate-none"></span>
                                    <span class="relative inline-flex h-2.5 w-2.5 rounded-full bg-teal"></span>
                                </span>
                                {{ config('portfolio.disponibilidad') }}
                            </p>
                        @endif

                        <h3 class="mt-5 text-3xl font-semibold tracking-tight">¿Hablamos?</h3>
                        <p class="mt-3 text-lg leading-relaxed text-muted">
                            ¿Tienes un proyecto, una oferta o te apetece charlar sobre tecnología? Escríbeme y te respondo lo antes posible.
                        </p>

                                               <x-contact-form />

                        @if (config('portfolio.email'))
                            <p class="mt-6 text-sm text-muted">
                                ¿Prefieres el correo de siempre?
                                <a href="mailto:{{ config('portfolio.email') }}" class="inline-flex items-center gap-1.5 font-medium text-accent underline-offset-2 hover:underline">
                                    <i class="fa-solid fa-envelope" aria-hidden="true"></i> Escríbeme directamente
                                </a>
                            </p>
                        @endif
                    </div>
                </div>

                <div class="space-y-4">
                    @if (config('portfolio.linkedin'))
                        <a href="{{ config('portfolio.linkedin') }}" target="_blank" rel="noopener noreferrer" data-tone="accent" class="tone-card flex items-center gap-4 rounded-2xl bg-page p-5">
                            <span class="tone-icon inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl">
                                <i class="fa-brands fa-linkedin" aria-hidden="true"></i>
                            </span>
                            <span>
                                <span class="block font-semibold">LinkedIn<span class="sr-only"> (se abre en una pestaña nueva)</span></span>
                                <span class="block text-muted">Conectemos</span>
                            </span>
                            <i class="fa-solid fa-arrow-right ml-auto text-muted" aria-hidden="true"></i>
                        </a>
                    @endif

                    @if (config('portfolio.github'))
                        <a href="{{ config('portfolio.github') }}" target="_blank" rel="noopener noreferrer" data-tone="violet" class="tone-card flex items-center gap-4 rounded-2xl bg-page p-5">
                            <span class="tone-icon inline-flex h-12 w-12 shrink-0 items-center justify-center rounded-xl">
                                <i class="fa-brands fa-github" aria-hidden="true"></i>
                            </span>
                            <span>
                                <span class="block font-semibold">GitHub<span class="sr-only"> (se abre en una pestaña nueva)</span></span>
                                <span class="block text-muted">Mira mi código</span>
                            </span>
                            <i class="fa-solid fa-arrow-right ml-auto text-muted" aria-hidden="true"></i>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </section>
@endsection
