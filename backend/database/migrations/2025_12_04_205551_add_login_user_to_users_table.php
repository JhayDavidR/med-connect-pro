<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Agregamos la columna login_user (entero, puede ser nulo)
            // 'after' indica después de qué columna ponerla (opcional, solo para orden visual en DB)
            $table->unsignedBigInteger('login_user')->nullable()->after('username');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('login_user');
        });
    }
};