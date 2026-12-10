<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Recuento de filas de cada tabla, para comprobar seeds y restauraciones de copias
Artisan::command('portfolio:filas', function () {
    $tablas = collect(Schema::getTableListing(schemaQualified: false))->sort()->values();

    $this->table(
        ['Tabla', 'Filas'],
        $tablas->map(fn (string $tabla) => [$tabla, DB::table($tabla)->count()])->all(),
    );
})->purpose('Muestra cuántas filas tiene cada tabla de la base de datos');
