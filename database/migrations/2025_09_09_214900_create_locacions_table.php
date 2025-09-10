<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('locaciones', function (Blueprint $table) {
            $table->engine = 'InnoDB';
            $table->id(); // BIGINT UNSIGNED AI
            $table->foreignId('campo_id')->constrained('campos')->cascadeOnDelete(); // BIGINT UNSIGNED
            $table->string('nombre', 150);
            $table->timestamps();
            $table->index(['campo_id', 'nombre']);
        });
    }
    public function down(): void
    {
        Schema::dropIfExists('locaciones');
    }
};
