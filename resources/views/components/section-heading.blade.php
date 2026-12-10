@props(['num', 'eyebrow', 'title', 'id'])

<div {{ $attributes->class(['relative']) }}>
    <span class="section-num" aria-hidden="true">{{ $num }}</span>
    <p class="relative font-mono text-sm font-semibold uppercase tracking-widest text-accent">
        <span aria-hidden="true">{{ $num }} / </span>{{ $eyebrow }}
    </p>
    <h2 id="{{ $id }}" class="relative mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">{{ $title }}</h2>
    <div class="relative mt-5 h-1 w-16 rounded-full bg-linear-to-r from-accent via-violet to-pink" aria-hidden="true"></div>
</div>
