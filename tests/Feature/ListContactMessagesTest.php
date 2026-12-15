<?php

namespace Tests\Feature;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ListContactMessagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_lista_los_mensajes_con_su_motivo(): void
    {
        ContactMessage::factory()->create(['email' => 'empleo@example.com', 'reason' => ContactReason::Empleo]);

        $this->artisan('portfolio:mensajes')
            ->expectsOutputToContain('empleo@example.com')
            ->expectsOutputToContain('Oferta de trabajo')
            ->assertSuccessful();
    }

    public function test_filtra_por_motivo(): void
    {
        ContactMessage::factory()->create(['email' => 'empleo@example.com', 'reason' => ContactReason::Empleo]);
        ContactMessage::factory()->create(['email' => 'oss@example.com', 'reason' => ContactReason::OpenSource]);

        $this->artisan('portfolio:mensajes', ['--motivo' => 'open_source'])
            ->expectsOutputToContain('oss@example.com')
            ->doesntExpectOutputToContain('empleo@example.com')
            ->assertSuccessful();
    }

    public function test_filtra_los_no_leidos(): void
    {
        ContactMessage::factory()->read()->create(['email' => 'leido@example.com']);
        ContactMessage::factory()->create(['email' => 'nuevo@example.com']);

        $this->artisan('portfolio:mensajes', ['--sin-leer' => true])
            ->expectsOutputToContain('nuevo@example.com')
            ->doesntExpectOutputToContain('leido@example.com')
            ->assertSuccessful();
    }

    public function test_un_motivo_desconocido_da_error(): void
    {
        $this->artisan('portfolio:mensajes', ['--motivo' => 'spam'])
            ->expectsOutputToContain('Motivo no válido')
            ->assertFailed();
    }

    public function test_ver_muestra_el_mensaje_y_lo_marca_como_leido(): void
    {
        $mensaje = ContactMessage::factory()->create(['message' => 'Texto completo del mensaje de prueba.']);

        $this->artisan('portfolio:mensajes', ['--ver' => $mensaje->id])
            ->expectsOutputToContain('Texto completo del mensaje de prueba.')
            ->assertSuccessful();

        $this->assertNotNull($mensaje->fresh()->read_at);
    }
}
