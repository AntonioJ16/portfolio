<?php

namespace Tests\Feature;

use App\Enums\ContactReason;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactViewTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // En el CI no existe public/build, así que no se resuelve el manifiesto de Vite
        $this->withoutVite();
    }

    public function test_la_portada_muestra_el_formulario_con_csrf_y_honeypot(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('action="'.route('contacto.store').'"', false);
        $response->assertSee('name="_token"', false);
        $response->assertSee('name="website"', false);
        $response->assertSee('name="privacy"', false);
        $response->assertSee(route('privacidad'), false);
    }

    public function test_el_desplegable_muestra_todos_los_motivos(): void
    {
        $response = $this->get('/');

        foreach (ContactReason::cases() as $motivo) {
            $response->assertSee('value="'.$motivo->value.'"', false);
            $response->assertSee($motivo->label());
        }
    }

    public function test_tras_enviar_se_muestra_el_aviso_de_exito(): void
    {
        $this->withSession(['contacto_enviado' => true])
            ->get('/')
            ->assertSee('He recibido tu mensaje');
    }

    public function test_los_errores_se_muestran_junto_a_su_campo(): void
    {
        $this->followingRedirects()
            ->post(route('contacto.store'), ['website' => '', 'name' => 'Ana'])
            ->assertSee('id="email-error"', false)
            ->assertSee('aria-invalid="true"', false)
            ->assertSee('value="Ana"', false);
    }

    public function test_la_pagina_de_privacidad_se_muestra(): void
    {
        $this->get(route('privacidad'))
            ->assertOk()
            ->assertSee('Política de privacidad')
            ->assertSee('12 meses')
            ->assertSee('artículo 6.1.a del RGPD');
    }

    public function test_el_pie_enlaza_a_la_privacidad(): void
    {
        $this->get('/')->assertSee('href="'.route('privacidad').'"', false);
    }
}
