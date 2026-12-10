<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\SkillCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // En el CI no existe public/build, así que no se resuelve el manifiesto de Vite
        $this->withoutVite();

        // Habilidades y proyectos reales, los mismos que en producción
        $this->seed();
    }

    public function test_la_portada_se_muestra_correctamente(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee(config('portfolio.name'));
        $response->assertSee(config('portfolio.tagline'));
    }

    public function test_sobre_mi_muestra_cada_parrafo_por_separado(): void
    {
        $parrafos = config('portfolio.about');

        $this->assertNotEmpty($parrafos);

        $response = $this->get('/');

        foreach ($parrafos as $parrafo) {
            $response->assertSee($parrafo);
        }

        preg_match('/<section id="sobre-mi".*?<\/section>/s', $response->getContent(), $seccion);

        $this->assertNotEmpty($seccion);
        $this->assertSame(count($parrafos), substr_count($seccion[0], '<p>'));
    }

    public function test_la_seccion_de_herramientas_muestra_cada_grupo(): void
    {
        $grupos = SkillCategory::ordered()->with('skills')->get();

        $this->assertNotEmpty($grupos);

        $response = $this->get('/');

        foreach ($grupos as $grupo) {
            $response->assertSee($grupo->title);

            foreach ($grupo->skills as $skill) {
                $response->assertSee($skill->name);
            }
        }

        // Los grupos salen en el orden de la columna position
        $response->assertSeeInOrder($grupos->pluck('title')->all());
    }

    public function test_la_seccion_de_proyectos_muestra_cada_proyecto(): void
    {
        $proyectos = Project::ordered()->get();

        $this->assertNotEmpty($proyectos);

        $response = $this->get('/');

        $response->assertSee('id="proyectos"', false);

        foreach ($proyectos as $proyecto) {
            $response->assertSee($proyecto->title);
            $response->assertSee($proyecto->description);
        }
    }

    public function test_la_seccion_de_contacto_muestra_el_email_si_esta_configurado(): void
    {
        config(['portfolio.email' => 'prueba@example.com']);

        $response = $this->get('/');

        $response->assertSee('id="contacto"', false);
        $response->assertSee('mailto:prueba@example.com', false);
    }

    public function test_sin_email_configurado_no_se_muestra_ningun_enlace_mailto(): void
    {
        config(['portfolio.email' => null]);

        $response = $this->get('/');

        $response->assertSee('id="contacto"', false);
        $response->assertDontSee('mailto:', false);
    }
}
