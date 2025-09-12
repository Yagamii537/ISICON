<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ordenes_trabajo', function (Blueprint $table) {
            $table->id();

            // Código de OT, ej: 152033-MNT-003-B21-2025
            $table->string('codigo', 40);

            // Ubicación: usamos area_id y derivamos locación/campo por relaciones
            $table->foreignId('area_id')->constrained('areas')->cascadeOnUpdate()->restrictOnDelete();

            // Metadatos básicos
            $table->string('titulo', 150)->nullable();
            $table->text('descripcion')->nullable();
            $table->string('solicitante', 150)->nullable();

            $table->enum('prioridad', ['baja', 'media', 'alta'])->default('media');
            $table->enum('estado', ['pendiente', 'en_progreso', 'cerrada', 'cancelada'])->default('pendiente');

            $table->date('fecha_solicitud')->nullable();
            $table->date('fecha_programada')->nullable();
            $table->date('fecha_cierre')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ordenes_trabajo');
    }
};
