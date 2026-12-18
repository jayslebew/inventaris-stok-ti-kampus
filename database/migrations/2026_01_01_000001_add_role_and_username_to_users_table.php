<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('username', 120)->unique()->after('name');
            $table->enum('role', ['admin', 'user'])->default('user')->after('password');
            $table->string('unit_kerja', 100)->default('Laboratorium TKITI')->after('role');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['username', 'role', 'unit_kerja']);
        });
    }
};
