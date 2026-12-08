<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // En el CI no existe public/build, así que no se resuelve el manifiesto de Vite
        $this->withoutVite();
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
        $response = $this->get('/');

        foreach (config('portfolio.stack') as $grupo) {
            $response->assertSee($grupo['titulo']);

            foreach ($grupo['items'] as $item) {
                $response->assertSee($item);
            }
        }
    }

    public function test_la_seccion_de_proyectos_muestra_cada_proyecto(): void
    {
        $proyectos = config('portfolio.projects');

        $this->assertNotEmpty($proyectos);

        $response = $this->get('/');

        $response->assertSee('id="proyectos"', false);

        foreach ($proyectos as $proyecto) {
            $response->assertSee($proyecto['titulo']);
            $response->assertSee($proyecto['descripcion']);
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
