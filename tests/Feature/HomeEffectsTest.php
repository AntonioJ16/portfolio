<?php

namespace Tests\Feature;

use Tests\TestCase;

class HomeEffectsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        // En el CI no existe public/build, así que no se resuelve el manifiesto de Vite
        $this->withoutVite();
    }

    public function test_el_tagline_esta_preparado_para_la_animacion_de_escritura(): void
    {
        $response = $this->get('/');

        $response->assertSee('data-typing', false);
        $response->assertSee('id="hero-canvas"', false);
    }

    public function test_muestra_la_disponibilidad_si_esta_configurada(): void
    {
        config(['portfolio.disponibilidad' => 'Abierto a ofertas de prueba']);

        $this->get('/')->assertSee('Abierto a ofertas de prueba');
    }

    public function test_oculta_la_disponibilidad_si_no_esta_configurada(): void
    {
        config(['portfolio.disponibilidad' => null]);

        $this->get('/')->assertDontSee('animate-ping', false);
    }

    public function test_un_proyecto_destacado_muestra_los_pasos_de_su_pipeline(): void
    {
        config(['portfolio.projects' => [[
            'titulo' => 'Proyecto de prueba',
            'descripcion' => 'Descripcion de prueba',
            'destacado' => true,
            'pasos' => ['Paso uno de prueba', 'Paso dos de prueba'],
        ]]]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Proyecto de prueba');
        $response->assertSee('Paso uno de prueba');
        $response->assertSee('Paso dos de prueba');
    }

    public function test_un_proyecto_sin_campos_opcionales_no_rompe_la_portada(): void
    {
        config(['portfolio.projects' => [[
            'titulo' => 'Proyecto minimo',
            'descripcion' => 'Solo con lo imprescindible',
        ]]]);

        $this->get('/')->assertOk()->assertSee('Proyecto minimo');
    }
}
