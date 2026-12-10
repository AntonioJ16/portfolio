const root = document.documentElement;
const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

// Marca que el JavaScript está activo (activa la aparición al hacer scroll)
root.classList.add('js-ready');

// --- Botón de modo claro/oscuro: recuerda la elección en el navegador ---
const toggle = document.getElementById('theme-toggle');

if (toggle) {
    toggle.setAttribute('aria-pressed', String(root.classList.contains('dark')));

    toggle.addEventListener('click', () => {
        const isDark = root.classList.toggle('dark');

        toggle.setAttribute('aria-pressed', String(isDark));

        try {
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
        } catch (e) {
            // Sin almacenamiento disponible: el cambio solo dura esta visita
        }
    });
}

// --- Aparición de los bloques al hacer scroll ---
const reveals = document.querySelectorAll('.on-scroll');

if ('IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { threshold: 0.12 },
    );

    reveals.forEach((el) => observer.observe(el));
} else {
    reveals.forEach((el) => el.classList.add('is-visible'));
}

// --- Texto que se escribe como código ---
const typing = document.querySelector('[data-typing]');

if (typing) {
    const text = typing.textContent.trim();
    const typed = document.createElement('span');
    const caret = document.createElement('span');
    const rest = document.createElement('span');

    caret.className = 'caret';
    rest.style.visibility = 'hidden';
    typing.replaceChildren(typed, caret, rest);
    typing.classList.add('is-ready');

    if (reduceMotion) {
        typed.textContent = text;
        caret.remove();
    } else {
        rest.textContent = text;
        let i = 0;

        const step = () => {
            i += 1;
            typed.textContent = text.slice(0, i);
            rest.textContent = text.slice(i);

            if (i < text.length) {
                const pause = /[,.:]/.test(text[i - 1]) ? 260 : 0;

                window.setTimeout(step, 22 + Math.random() * 38 + pause);
            }
        };

        window.setTimeout(step, 700);
    }
}

// --- Cuadrícula del hero: celdas que se iluminan y reaccionan al ratón ---
const canvas = document.getElementById('hero-canvas');

if (canvas && !reduceMotion) {
    const ctx = canvas.getContext('2d');
    const CELL = 48; // mismo tamaño que la cuadrícula dibujada con CSS
    const MAX_CELLS = 36; // celdas encendidas a la vez
    const SPAWN_EVERY = 160; // ms entre celdas nuevas
    const RADIUS = 3; // radio de brillo alrededor del ratón, en celdas

    let width = 0;
    let height = 0;
    let colors = [];
    let cells = [];
    let pointer = null;
    let running = false;
    let rafId = 0;
    let last = 0;
    let acc = 0;

    const readColors = () => {
        const style = getComputedStyle(root);

        colors = ['--c-accent', '--c-violet', '--c-pink', '--c-cyan'].map((name) => style.getPropertyValue(name).trim());
    };

    const resize = () => {
        const dpr = window.devicePixelRatio || 1;
        const rect = canvas.getBoundingClientRect();

        width = rect.width;
        height = rect.height;
        canvas.width = Math.round(width * dpr);
        canvas.height = Math.round(height * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
    };

    const paint = (col, row, color, alpha) => {
        ctx.globalAlpha = alpha;
        ctx.fillStyle = color;
        ctx.fillRect(col * CELL + 1, row * CELL + 1, CELL - 1, CELL - 1);
    };

    const spawn = (now) => {
        if (cells.length >= MAX_CELLS) {
            return;
        }

        cells.push({
            col: Math.floor(Math.random() * (width / CELL)),
            row: Math.floor(Math.pow(Math.random(), 1.6) * (height / CELL)), // más celdas arriba
            color: colors[Math.floor(Math.random() * colors.length)],
            born: now,
            life: 2200 + Math.random() * 2600,
        });
    };

    const frame = (now) => {
        if (!running) {
            return;
        }

        acc += Math.min(now - last, 100);
        last = now;

        while (acc >= SPAWN_EVERY) {
            spawn(now);
            acc -= SPAWN_EVERY;
        }

        ctx.clearRect(0, 0, width, height);
        cells = cells.filter((cell) => now - cell.born < cell.life);

        cells.forEach((cell) => {
            const t = (now - cell.born) / cell.life;

            paint(cell.col, cell.row, cell.color, Math.sin(Math.PI * t) * 0.35);
        });

        if (pointer) {
            const pc = Math.floor(pointer.x / CELL);
            const pr = Math.floor(pointer.y / CELL);

            for (let dc = -RADIUS; dc <= RADIUS; dc += 1) {
                for (let dr = -RADIUS; dr <= RADIUS; dr += 1) {
                    const dist = Math.hypot(dc, dr);

                    if (dist <= RADIUS) {
                        paint(pc + dc, pr + dr, colors[0], (1 - dist / RADIUS) * 0.45);
                    }
                }
            }
        }

        rafId = requestAnimationFrame(frame);
    };

    const start = () => {
        if (running) {
            return;
        }

        running = true;
        last = performance.now();
        rafId = requestAnimationFrame(frame);
    };

    const stop = () => {
        running = false;
        cancelAnimationFrame(rafId);
    };

    readColors();
    new MutationObserver(readColors).observe(root, { attributes: true, attributeFilter: ['class'] });
    new ResizeObserver(resize).observe(canvas);

    // Solo anima mientras el hero está a la vista
    new IntersectionObserver((entries) => {
        if (entries[0].isIntersecting) {
            start();
        } else {
            stop();
        }
    }).observe(canvas);

    const hero = canvas.parentElement;

    hero.addEventListener('pointermove', (event) => {
        const rect = canvas.getBoundingClientRect();

        pointer = { x: event.clientX - rect.left, y: event.clientY - rect.top };
    });
    hero.addEventListener('pointerleave', () => {
        pointer = null;
    });
}
