<?php

namespace Tests\Feature\Database;

use App\Models\ContactMessage;
use App\Models\Project;
use App\Models\Skill;
use App\Models\SkillCategory;
use Database\Seeders\ProjectSeeder;
use Database\Seeders\SkillSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeedTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Filas esperadas tras el seed. Son las que se comprueban al restaurar una copia.
     */
    private const EXPECTED_ROWS = [
        'skill_categories' => 6,
        'skills' => 23,
        'projects' => 1,
        'contact_messages' => 1,
        'users' => 0,
        'password_reset_tokens' => 0,
    ];

    public function test_el_seed_crea_el_numero_de_filas_esperado(): void
    {
        $this->seed();

        foreach (self::EXPECTED_ROWS as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
    }

    public function test_los_recuentos_coinciden_con_los_datos_de_los_seeders(): void
    {
        $skills = array_sum(array_map(fn ($category) => count($category['skills']), SkillSeeder::CATEGORIES));

        $this->assertSame(self::EXPECTED_ROWS['skill_categories'], count(SkillSeeder::CATEGORIES));
        $this->assertSame(self::EXPECTED_ROWS['skills'], $skills);
        $this->assertSame(self::EXPECTED_ROWS['projects'], count(ProjectSeeder::PROJECTS));
    }

    public function test_los_seeders_tienen_los_mismos_datos_que_config_portfolio(): void
    {
        // Mientras la portada lea config/portfolio.php, los dos sitios deben coincidir
        $stack = collect(config('portfolio.stack'))
            ->map(fn ($grupo) => [$grupo['clave'], $grupo['titulo'], $grupo['icono'], $grupo['tono'], $grupo['items']])
            ->all();
        $seeder = collect(SkillSeeder::CATEGORIES)
            ->map(fn ($grupo) => [$grupo['slug'], $grupo['title'], $grupo['icon'], $grupo['tone'], $grupo['skills']])
            ->all();

        $this->assertSame($stack, $seeder);
        $this->assertSame(
            collect(config('portfolio.projects'))->pluck('titulo')->all(),
            array_column(ProjectSeeder::PROJECTS, 'title'),
        );
    }

    public function test_ejecutar_el_seed_dos_veces_no_duplica_filas(): void
    {
        $this->seed();
        $this->seed();

        foreach (self::EXPECTED_ROWS as $table => $count) {
            $this->assertDatabaseCount($table, $count);
        }
    }

    public function test_las_habilidades_se_guardan_en_orden_dentro_de_su_grupo(): void
    {
        $this->seed();

        $categories = SkillCategory::ordered()->with('skills')->get();

        $this->assertSame(array_column(SkillSeeder::CATEGORIES, 'slug'), $categories->pluck('slug')->all());
        $this->assertSame(['PHP', 'Laravel', 'Python'], $categories->first()->skills->pluck('name')->all());
    }

    public function test_los_proyectos_devuelven_listas_y_booleanos(): void
    {
        $this->seed();

        $project = Project::ordered()->firstOrFail();

        $this->assertTrue($project->featured);
        $this->assertContains('Laravel', $project->technologies);
        $this->assertIsArray($project->steps);
        $this->assertNull($project->demo_url);
    }

    public function test_el_mensaje_de_ejemplo_usa_datos_ficticios_y_esta_sin_leer(): void
    {
        $this->seed();

        $message = ContactMessage::firstOrFail();

        $this->assertStringEndsWith('@example.com', $message->email);
        $this->assertNull($message->read_at);
    }

    public function test_las_factories_crean_filas_validas(): void
    {
        SkillCategory::factory()->has(Skill::factory()->count(2))->create();
        Project::factory()->featured()->create();
        ContactMessage::factory()->read()->create();

        $this->assertDatabaseCount('skills', 2);
        $this->assertTrue(Project::firstOrFail()->featured);
        $this->assertNotNull(ContactMessage::firstOrFail()->read_at);
    }
}
