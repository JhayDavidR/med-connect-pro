<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('profiles', function (Blueprint $table) {
            $table->bigIncrements('id'); // Usar bigIncrements para asegurar el nombre 'id'
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        // Aseguramos que la tabla se elimine
        Schema::dropIfExists('profiles'); 
    }
};