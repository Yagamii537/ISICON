<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orden_items', function (Blueprint $table) {
            $table->id();

            $table->foreignId('orden_id')->constrained('ordenes_trabajo')->cascadeOnDelete();

            $table->foreignId('activo_id')->nullable()->constrained('activos')->nullOnDelete();
            $table->foreignId('componente_id')->nullable()->constrained('componentes')->nullOnDelete();

            $table->text('notas')->nullable();
            $table->timestamps();

            // Evitar duplicado exacto dentro de la orden
            $table->unique(['orden_id', 'activo_id', 'componente_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orden_items');
    }
};
