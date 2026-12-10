<?php

namespace Tests\Feature\Database;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CountRowsCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_comando_muestra_las_filas_de_cada_tabla_tras_el_seed(): void
    {
        $this->seed();

        $this->artisan('portfolio:filas')
            ->expectsTable(['Tabla', 'Filas'], [
                ['cache', 0],
                ['cache_locks', 0],
                ['contact_messages', 1],
                ['failed_jobs', 0],
                ['job_batches', 0],
                ['jobs', 0],
                ['migrations', 6],
                ['password_reset_tokens', 0],
                ['projects', 1],
                ['sessions', 0],
                ['skill_categories', 6],
                ['skills', 23],
                ['users', 0],
            ])
            ->assertSuccessful();
    }
}
