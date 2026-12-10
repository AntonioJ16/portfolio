<?php

namespace Database\Seeders;

use App\Models\Project;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Proyectos en el orden en que se muestran.
     * Hoy son los mismos datos que config/portfolio.php ('projects').
     *
     * @var list<array<string, mixed>>
     */
    public const PROJECTS = [
        [
            'slug' => 'portfolio',
            'title' => 'Este portfolio',
            'description' => 'Portfolio personal construido con Laravel 13, Tailwind v4 y MariaDB en Docker Compose, con integración continua en GitHub Actions.',
            'icon' => 'fa-solid fa-code',
            'tone' => 'accent',
            'featured' => true,
            'technologies' => ['Laravel', 'Tailwind', 'MariaDB', 'Docker', 'GitHub Actions'],
            'steps' => ['Lint con Pint', 'Tests con PHPUnit', 'Build con Vite', 'Auditoría de dependencias'],
            'repo_url' => 'https://github.com/AntonioJ16/portfolio',
            'demo_url' => null,
        ],
    ];

    /**
     * Idempotente: se puede ejecutar varias veces sin duplicar filas.
     */
    public function run(): void
    {
        foreach (self::PROJECTS as $position => $data) {
            Project::updateOrCreate(
                ['slug' => $data['slug']],
                [...$data, 'position' => $position],
            );
        }
    }
}
