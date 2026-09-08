<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Normalizar categorías antiguas a la taxonomía estándar
        DB::table('news')->whereIn('category', ['Logros', 'logros'])->update(['category' => 'institucional']);
        DB::table('news')->whereIn('category', ['Admisiones', 'admisiones'])->update(['category' => 'comunicado']);
        DB::table('news')->whereIn('category', ['Académico', 'Academico', 'académico'])->update(['category' => 'academico']);
        DB::table('news')->whereIn('category', ['Deportivo', 'deportivo'])->update(['category' => 'deportes']);
        DB::table('news')->whereIn('category', ['Cultural', 'cultural'])->update(['category' => 'cultural']);
        DB::table('news')->whereIn('category', ['Institucional', 'institucional'])->update(['category' => 'institucional']);
        DB::table('news')->whereIn('category', ['Comunicado', 'comunicado'])->update(['category' => 'comunicado']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No es necesario revertir a datos inconsistentes
    }
};
