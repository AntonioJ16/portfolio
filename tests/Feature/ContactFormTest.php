<?php

namespace Tests\Feature;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use RefreshDatabase;

    /** @return array<string, string> */
    private function datosValidos(array $cambios = []): array
    {
        return array_merge([
            'name' => 'Ana Pérez',
            'email' => 'ana@example.com',
            'reason' => 'empleo',
            'company' => 'Empresa de ejemplo',
            'message' => 'Hola, tenemos una oferta de backend con Laravel que puede interesarte.',
            'privacy' => '1',
            'website' => '',
        ], $cambios);
    }

    public function test_un_mensaje_valido_se_guarda_con_motivo_y_consentimiento(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos())
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHas('contacto_enviado', true)
            ->assertSessionHasNoErrors();

        $mensaje = ContactMessage::sole();

        $this->assertSame('ana@example.com', $mensaje->email);
        $this->assertSame(ContactReason::Empleo, $mensaje->reason);
        $this->assertSame('Empresa de ejemplo', $mensaje->company);
        $this->assertNotNull($mensaje->consented_at);
        $this->assertNull($mensaje->read_at);
    }

    public function test_la_empresa_es_opcional(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos(['company' => '']))
            ->assertSessionHasNoErrors();

        $this->assertNull(ContactMessage::sole()->company);
    }

    public function test_los_campos_obligatorios_se_validan(): void
    {
        $this->post(route('contacto.store'), ['website' => ''])
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHasErrors(['name', 'email', 'reason', 'message', 'privacy']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_rechaza_un_email_o_un_motivo_no_validos(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos([
            'email' => 'no-es-un-email',
            'reason' => 'spam',
        ]))->assertSessionHasErrors(['email', 'reason']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_sin_aceptar_la_privacidad_no_se_guarda(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos(['privacy' => '']))
            ->assertSessionHasErrors('privacy');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_si_hay_errores_se_conserva_lo_escrito(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos(['email' => 'mal']))
            ->assertSessionHasInput('name', 'Ana Pérez');
    }

    public function test_el_honeypot_finge_exito_pero_no_guarda_nada(): void
    {
        $this->post(route('contacto.store'), $this->datosValidos(['website' => 'https://spam.example']))
            ->assertRedirect(route('home').'#contacto')
            ->assertSessionHas('contacto_enviado', true);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_limita_a_tres_envios_cada_diez_minutos(): void
    {
        for ($i = 0; $i < 3; $i++) {
            $this->post(route('contacto.store'), $this->datosValidos())->assertSessionHasNoErrors();
        }

        $this->post(route('contacto.store'), $this->datosValidos())
            ->assertSessionHasErrors('contacto');

        $this->assertDatabaseCount('contact_messages', 3);

        // Pasada la ventana se puede volver a escribir
        $this->travel(11)->minutes();

        $this->post(route('contacto.store'), $this->datosValidos())->assertSessionHasNoErrors();
        $this->assertDatabaseCount('contact_messages', 4);
    }
}
