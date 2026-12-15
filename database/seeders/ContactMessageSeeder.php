<?php

namespace Database\Seeders;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Database\Seeder;

class ContactMessageSeeder extends Seeder
{
    /**
     * Un mensaje de ejemplo con datos ficticios (dominio reservado example.com),
     * para poder comprobar restauraciones contando filas. No es un mensaje real.
     * updateOrCreate completa también la fila creada antes de existir el motivo.
     */
    public function run(): void
    {
        ContactMessage::updateOrCreate(
            ['email' => 'ejemplo@example.com', 'subject' => 'Mensaje de prueba del seeder'],
            [
                'name' => 'Persona de ejemplo',
                'reason' => ContactReason::OpenSource,
                'company' => null,
                'message' => 'Hola, este mensaje lo crea el seeder para verificar que la tabla de mensajes de contacto se restaura bien.',
                // Fecha fija para que repetir el seed no modifique la fila
                'consented_at' => '2026-12-15 00:00:00',
            ],
        );
    }
}
