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
        Schema::table('candidates', function (Blueprint $table) {
            $table->foreignId('election_id')->constrained()->onDelete('cascade')->after('id');
            $table->string('nombre')->after('election_id');
            $table->string('sigla')->after('nombre');
            $table->string('color_hex', 7)->after('sigla');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('candidates', function (Blueprint $table) {
            $table->dropForeign(['election_id']);
            $table->dropColumn(['election_id', 'nombre', 'sigla', 'color_hex']);
        });
    }
};
