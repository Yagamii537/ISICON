<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('activos', function (Blueprint $table) {
            $table->id();

            // Relación: cada activo pertenece a un Área
            $table->foreignId('area_id')
                ->constrained('areas')
                ->cascadeOnUpdate()
                ->restrictOnDelete();

            // Campos solicitados
            $table->string('nombre', 150);
            $table->string('tag', 50)->nullable()->index();
            $table->string('caf', 50)->nullable()->index();
            $table->string('serie', 100)->nullable()->index();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activos');
    }
};
