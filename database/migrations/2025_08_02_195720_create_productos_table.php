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
        Schema::create('productos', function (Blueprint $table) {
            // $table->foreign('category_id')
            $table->foreign('categoria_id')
            ->nullable()
            ->constrained('categorias')
            ->nullOnDelete();
            $table->bigIncrements('id');
            $table->string('nombre');
            $table->string('descripcion');
            $table->double('precio',5,2);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
        });
    }
};
