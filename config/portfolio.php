<?php

// Datos personales del portfolio (públicos). El email se lee del .env para no subirlo al repositorio.
return [
    'name' => 'Antonio José Diaz Peña',
    'role' => 'Desarrollador full-stack',
    'tagline' => 'Aplicaciones web de principio a fin: backend, bases de datos y despliegue con Docker. Siempre aprendiendo, ahora con Rust, Godot y Kotlin.',
    // Texto de la insignia de la sección de contacto. Pon null para ocultarla.
    'disponibilidad' => 'Abierto a nuevas oportunidades',
    'about' => [
        'Desarrollador Full Stack con experiencia en desarrollo de aplicaciones utilizando PHP, JavaScript, React, Python y CSS, así como frameworks y herramientas del ecosistema web, entre ellos Laravel.',
        'Cuento con conocimientos en bases de datos relacionales y SQL, especialmente MySQL y MariaDB, y experiencia trabajando con herramientas de control de versiones como Git y GitHub.',
        'También tengo conocimientos de Docker, Docker Compose y entornos Linux, que utilizo para configurar y gestionar entornos de desarrollo.',
        'Además de mi experiencia principal, continúo ampliando mis competencias en otros lenguajes como Java, C, C++, C# y Rust, así como en desarrollo de videojuegos con Unity.',
        'Integro herramientas de inteligencia artificial en mi flujo de trabajo para mejorar la productividad, facilitar la resolución de problemas, analizar código y acelerar el aprendizaje de nuevas tecnologías, manteniendo siempre la revisión y validación técnica de los resultados.',
    ],
    // Provisional: más adelante estos datos pasan a la tabla de habilidades de la base de datos
    // 'tono' elige el color de la tarjeta: accent, violet, pink, orange, teal o cyan
    'stack' => [
        ['clave' => 'backend', 'titulo' => 'Backend', 'icono' => 'fa-solid fa-server', 'tono' => 'violet', 'items' => ['PHP', 'Laravel', 'Python']],
        ['clave' => 'frontend', 'titulo' => 'Frontend', 'icono' => 'fa-solid fa-display', 'tono' => 'pink', 'items' => ['JavaScript', 'React', 'CSS']],
        ['clave' => 'datos', 'titulo' => 'Datos', 'icono' => 'fa-solid fa-database', 'tono' => 'teal', 'items' => ['SQL', 'MySQL', 'MariaDB']],
        ['clave' => 'devops', 'titulo' => 'Entorno y despliegue', 'icono' => 'fa-solid fa-cubes', 'tono' => 'orange', 'items' => ['Docker', 'Docker Compose', 'Linux', 'Git', 'GitHub']],
        ['clave' => 'lenguajes', 'titulo' => 'Lenguajes y videojuegos', 'icono' => 'fa-solid fa-gamepad', 'tono' => 'cyan', 'items' => ['Java', 'C++', 'C#', 'Unity']],
        ['clave' => 'aprendiendo', 'titulo' => 'Siguiendo aprendiendo', 'icono' => 'fa-solid fa-seedling', 'tono' => 'accent', 'items' => ['C', 'Rust', 'Godot', 'Kotlin', 'Vue']],
    ],
    // Provisional: más adelante estos datos pasan a la tabla de proyectos de la base de datos
    'projects' => [
        [
            'titulo' => 'Este portfolio',
            'descripcion' => 'Portfolio personal construido con Laravel 13, Tailwind v4 y MariaDB en Docker Compose, con integración continua en GitHub Actions.',
            'icono' => 'fa-solid fa-code',
            'tono' => 'accent',
            'destacado' => true,
            'tecnologias' => ['Laravel', 'Tailwind', 'MariaDB', 'Docker', 'GitHub Actions'],
            'pasos' => ['Lint con Pint', 'Tests con PHPUnit', 'Build con Vite', 'Auditoría de dependencias'],
            'repo' => 'https://github.com/AntonioJ16/portfolio',
            'demo' => null,
        ],
    ],
    'github' => 'https://github.com/AntonioJ16',
    'linkedin' => 'https://www.linkedin.com/in/antonio-jos%C3%A9-d%C3%ADaz-pe%C3%B1a-655459231/',
    'email' => env('PORTFOLIO_EMAIL'),
];
