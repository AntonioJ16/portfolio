<?php

namespace App\Console\Commands;

use App\Enums\ContactReason;
use App\Models\ContactMessage;
use Illuminate\Console\Command;

class ListContactMessages extends Command
{
    protected $signature = 'portfolio:mensajes
        {--motivo= : Filtra por motivo (empleo, freelance, open_source, colaboracion, otro)}
        {--sin-leer : Solo los mensajes sin leer}
        {--ver= : Muestra el mensaje completo con ese id y lo marca como leído}';

    protected $description = 'Lista los mensajes del formulario de contacto, con filtro por motivo';

    public function handle(): int
    {
        if ($this->option('ver') !== null) {
            return $this->ver((int) $this->option('ver'));
        }

        $consulta = ContactMessage::query()->latest();

        if ($this->option('motivo') !== null) {
            $motivo = ContactReason::tryFrom($this->option('motivo'));

            if ($motivo === null) {
                $validos = implode(', ', array_column(ContactReason::cases(), 'value'));
                $this->error("Motivo no válido. Usa uno de estos: {$validos}");

                return self::FAILURE;
            }

            $consulta->where('reason', $motivo);
        }

        if ($this->option('sin-leer')) {
            $consulta->whereNull('read_at');
        }

        $mensajes = $consulta->get();

        if ($mensajes->isEmpty()) {
            $this->info('No hay mensajes con esos filtros.');

            return self::SUCCESS;
        }

        $this->table(
            ['Id', 'Fecha', 'Nombre', 'Email', 'Motivo', 'Empresa', 'Leído'],
            $mensajes->map(fn (ContactMessage $m) => [
                $m->id,
                $m->created_at?->format('Y-m-d H:i'),
                $m->name,
                $m->email,
                $m->reason->label(),
                $m->company ?? '-',
                $m->read_at ? 'sí' : 'no',
            ])->all(),
        );

        $this->line("Total: {$mensajes->count()}. Para leer uno entero: php artisan portfolio:mensajes --ver=ID");

        return self::SUCCESS;
    }

    private function ver(int $id): int
    {
        $mensaje = ContactMessage::find($id);

        if ($mensaje === null) {
            $this->error("No existe ningún mensaje con id {$id}.");

            return self::FAILURE;
        }

        $this->line("De: {$mensaje->name} <{$mensaje->email}>");
        $this->line("Motivo: {$mensaje->reason->label()}");
        $this->line('Empresa: '.($mensaje->company ?? '-'));
        $this->line("Fecha: {$mensaje->created_at?->format('Y-m-d H:i')}");
        $this->newLine();
        $this->line($mensaje->message);

        // read_at no es asignable en masa (no llega del formulario), así que se marca a mano
        if ($mensaje->read_at === null) {
            $mensaje->read_at = now();
            $mensaje->save();
        }

        return self::SUCCESS;
    }
}
