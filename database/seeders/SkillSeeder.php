<?php

namespace Database\Seeders;

use App\Models\SkillCategory;
use Illuminate\Database\Seeder;

class SkillSeeder extends Seeder
{
    /**
     * Grupos de habilidades con sus elementos, en el orden en que se muestran.
     * Hoy son los mismos datos que config/portfolio.php ('stack').
     *
     * @var list<array{slug: string, title: string, icon: string, tone: string, skills: list<string>}>
     */
    public const CATEGORIES = [
        ['slug' => 'backend', 'title' => 'Backend', 'icon' => 'fa-solid fa-server', 'tone' => 'violet', 'skills' => ['PHP', 'Laravel', 'Python']],
        ['slug' => 'frontend', 'title' => 'Frontend', 'icon' => 'fa-solid fa-display', 'tone' => 'pink', 'skills' => ['JavaScript', 'React', 'CSS']],
        ['slug' => 'datos', 'title' => 'Datos', 'icon' => 'fa-solid fa-database', 'tone' => 'teal', 'skills' => ['SQL', 'MySQL', 'MariaDB']],
        ['slug' => 'devops', 'title' => 'Entorno y despliegue', 'icon' => 'fa-solid fa-cubes', 'tone' => 'orange', 'skills' => ['Docker', 'Docker Compose', 'Linux', 'Git', 'GitHub']],
        ['slug' => 'lenguajes', 'title' => 'Lenguajes y videojuegos', 'icon' => 'fa-solid fa-gamepad', 'tone' => 'cyan', 'skills' => ['Java', 'C++', 'C#', 'Unity']],
        ['slug' => 'aprendiendo', 'title' => 'Siguiendo aprendiendo', 'icon' => 'fa-solid fa-seedling', 'tone' => 'accent', 'skills' => ['C', 'Rust', 'Godot', 'Kotlin', 'Vue']],
    ];

    /**
     * Idempotente: se puede ejecutar varias veces sin duplicar filas.
     */
    public function run(): void
    {
        foreach (self::CATEGORIES as $position => $data) {
            $category = SkillCategory::updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'title' => $data['title'],
                    'icon' => $data['icon'],
                    'tone' => $data['tone'],
                    'position' => $position,
                ],
            );

            foreach ($data['skills'] as $skillPosition => $name) {
                $category->skills()->updateOrCreate(
                    ['name' => $name],
                    ['position' => $skillPosition],
                );
            }
        }
    }
}
