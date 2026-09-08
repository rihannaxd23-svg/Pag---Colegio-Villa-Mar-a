<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->json('cycles')->nullable()->after('features');
            $table->string('dark_card_badge', 150)->nullable()->after('cycles');
            $table->string('dark_card_title', 250)->nullable()->after('dark_card_badge');
            $table->text('dark_card_desc')->nullable()->after('dark_card_title');
            $table->json('stats')->nullable()->after('dark_card_desc');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('education_levels', function (Blueprint $table) {
            $table->dropColumn(['cycles', 'dark_card_badge', 'dark_card_title', 'dark_card_desc', 'stats']);
        });
    }
};
