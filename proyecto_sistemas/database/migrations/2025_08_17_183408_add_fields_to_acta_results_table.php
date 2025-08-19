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
        Schema::table('acta_results', function (Blueprint $table) {
            $table->foreignId('acta_id')->constrained()->onDelete('cascade')->after('id');
            $table->foreignId('candidate_id')->constrained()->onDelete('cascade')->after('acta_id');
            $table->integer('votos')->default(0)->after('candidate_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('acta_results', function (Blueprint $table) {
            $table->dropForeign(['acta_id', 'candidate_id']);
            $table->dropColumn(['acta_id', 'candidate_id', 'votos']);
        });
    }
};
