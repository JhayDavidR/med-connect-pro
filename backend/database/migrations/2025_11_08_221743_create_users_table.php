<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id(); // Usa $table->id() para la clave primaria autoincremental (bigInt, unsigned)
            $table->string('email', 200)->unique();
            $table->string('password', 255);
            $table->string('first_name', 100);
            $table->string('last_name', 100);
            $table->unsignedBigInteger('document_type_id')->nullable();
            $table->string('document_number', 50)->nullable();
            $table->string('username', 100)->unique(); 
            $table->string('address', 150)->nullable();
            $table->string('phone', 20)->nullable();
            
            // Columnas para claves foráneas. NO se define la relación aquí.
            $table->unsignedBigInteger('area_id')->nullable();
            $table->unsignedBigInteger('profile_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            
            $table->date('created_date')->nullable();
            $table->time('created_time')->nullable();
            $table->string('created_by', 200)->nullable();
            $table->date('updated_date')->nullable();
            $table->time('updated_time')->nullable();
            $table->string('updated_by', 200)->nullable();
            $table->timestamps();

            // *** SE ELIMINARON las relaciones foráneas de aquí (foreign keys) ***
            // *** Serán añadidas en una migración separada (ver paso 2) ***
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};