<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Datos del portfolio. Reproducible e idempotente: tras `php artisan migrate --seed`
     * (o `php artisan db:seed` repetido) quedan siempre las mismas filas.
     * No crea usuarios: la web no tiene inicio de sesión.
     */
    public function run(): void
    {
        $this->call([
            SkillSeeder::class,
            ProjectSeeder::class,
            ContactMessageSeeder::class,
        ]);
    }
}
