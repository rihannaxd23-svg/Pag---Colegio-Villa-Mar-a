<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admissions', function (Blueprint $table) {
            $table->id();
            $table->string('student_full_name');
            $table->date('student_birth_date')->nullable();
            $table->string('parent_name');
            $table->string('email');
            $table->string('phone');
            $table->string('level_applying'); // Inicial 3 años, Primaria 1°, etc.
            $table->string('current_school')->nullable();
            $table->enum('status', ['pendiente', 'en_revision', 'contactado', 'aprobado', 'rechazado'])->default('pendiente');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admissions');
    }
};
