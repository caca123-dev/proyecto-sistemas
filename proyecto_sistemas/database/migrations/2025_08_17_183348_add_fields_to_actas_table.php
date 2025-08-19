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
        Schema::table('actas', function (Blueprint $table) {
            $table->foreignId('election_id')->constrained()->onDelete('cascade')->after('id');
            $table->foreignId('mesa_id')->constrained()->onDelete('cascade')->after('election_id');
            $table->foreignId('user_id')->constrained()->onDelete('cascade')->after('mesa_id');
            $table->integer('blancos')->default(0)->after('user_id');
            $table->integer('nulos')->default(0)->after('blancos');
            $table->text('observaciones')->nullable()->after('nulos');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('actas', function (Blueprint $table) {
            $table->dropForeign(['election_id', 'mesa_id', 'user_id']);
            $table->dropColumn(['election_id', 'mesa_id', 'user_id', 'blancos', 'nulos', 'observaciones']);
        });
    }
};
