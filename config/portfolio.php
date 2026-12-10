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
    // Las habilidades y los proyectos están en la base de datos: database/seeders/SkillSeeder.php y ProjectSeeder.php
    'github' => 'https://github.com/AntonioJ16',
    'linkedin' => 'https://www.linkedin.com/in/antonio-jos%C3%A9-d%C3%ADaz-pe%C3%B1a-655459231/',
    'email' => env('PORTFOLIO_EMAIL'),
];
