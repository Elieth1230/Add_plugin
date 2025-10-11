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
        Schema::create('cars', function (Blueprint $table) {
            $table->id();
            $table->string('brand');              // Marca del carro
            $table->string('model');              // Modelo del carro
            $table->integer('year');              // Año del carro
            $table->decimal('price', 10, 2);      // Precio del carro
            $table->text('description')->nullable(); // Descripción opcional
            $table->string('image')->nullable();  // Imagen opcional
            $table->string('color')->nullable();  // Color del carro
            $table->integer('mileage')->nullable(); // Kilometraje
            $table->enum('fuel_type', ['gasoline', 'diesel', 'electric', 'hybrid'])->default('gasoline');
            $table->enum('transmission', ['manual', 'automatic'])->default('manual');
            $table->boolean('is_available')->default(true); // Disponible para venta
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cars');
    }
};
