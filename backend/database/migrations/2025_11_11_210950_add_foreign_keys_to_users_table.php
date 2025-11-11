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
        // Usamos Schema::table para modificar la tabla 'users'
        Schema::table('users', function (Blueprint $table) {
            // Se asume que todas las tablas (areas, profiles, document_types, statuses)
            // se crearon correctamente con claves 'id' de tipo BIGINT.

            $table->foreign('area_id')->references('id')->on('areas')->onDelete('set null');
            $table->foreign('document_type_id')->references('id')->on('document_types')->onDelete('set null');
            $table->foreign('profile_id')->references('id')->on('profiles')->onDelete('set null');
            $table->foreign('status_id')->references('id')->on('statuses')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Al hacer el rollback, eliminamos las claves foráneas
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['area_id']);
            $table->dropForeign(['document_type_id']);
            $table->dropForeign(['profile_id']);
            $table->dropForeign(['status_id']);
        });
    }
};