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
Schema::create('pages', function (Blueprint $table) {
        $table->id();
        $table->string('title');         // Título que se verá en el nav
        $table->string('icon')->nullable();
            $table->string('slug')->unique(); // para generar la url
 // icono opcional (ej. "bi-house")
    $table->string('custom_url')->nullable(); // si el usuario quiere poner una URL externa o nombre de ruta
        $table->boolean('is_active')->default(true);
        $table->integer('order')->default(0); // para ordenar el nav
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
