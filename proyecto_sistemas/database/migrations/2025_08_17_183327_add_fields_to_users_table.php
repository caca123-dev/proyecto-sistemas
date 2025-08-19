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
        Schema::table('users', function (Blueprint $table) {
            $table->string('username')->unique()->after('id');
            $table->string('full_name')->after('username');
            $table->string('ci')->after('full_name');
            $table->foreignId('mesa_id')->nullable()->constrained()->onDelete('set null')->after('ci');
            $table->string('role')->default('user')->after('mesa_id');
            $table->boolean('is_active')->default(true)->after('role');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['mesa_id']);
            $table->dropColumn(['username', 'full_name', 'ci', 'mesa_id', 'role', 'is_active']);
        });
    }
};
