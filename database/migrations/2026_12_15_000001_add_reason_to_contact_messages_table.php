<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Añade el motivo del contacto (para filtrar), la empresa opcional y la
     * fecha en que se aceptó la política de privacidad (prueba del consentimiento, RGPD).
     */
    public function up(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            // Valor de App\Enums\ContactReason. Las filas que ya existan quedan como 'otro'.
            $table->string('reason', 30)->default('otro')->after('email');
            $table->string('company', 150)->nullable()->after('reason');
            $table->timestamp('consented_at')->nullable()->after('message');

            $table->index('reason');
        });
    }

    public function down(): void
    {
        Schema::table('contact_messages', function (Blueprint $table) {
            // Primero el índice: SQLite no deja borrar una columna indexada
            $table->dropIndex(['reason']);
            $table->dropColumn(['reason', 'company', 'consented_at']);
        });
    }
};
