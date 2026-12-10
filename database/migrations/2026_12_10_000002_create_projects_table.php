<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 100)->unique();
            $table->string('title', 150);
            $table->text('description');
            $table->string('icon', 100)->default('fa-solid fa-code');
            $table->string('tone', 20)->default('accent');
            $table->boolean('featured')->default(false);
            // Listas cortas de texto: en MariaDB JSON es LONGTEXT con comprobación JSON_VALID
            $table->json('technologies');
            $table->json('steps')->nullable();
            $table->string('repo_url')->nullable();
            $table->string('demo_url')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
