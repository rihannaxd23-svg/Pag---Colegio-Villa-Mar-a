<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('workshops', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['taller', 'deporte', 'arte', 'tecnologia'])->default('taller');
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->string('schedule')->nullable();
            $table->string('target_levels')->nullable(); // Ej: Primaria y Secundaria
            $table->integer('order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('workshops');
    }
};
