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
    Schema::table('categorias', function (Blueprint $table) {
         $table->string('color', 7)->default('#ffffff')->after('descripcion');
    $table->enum('tipo', ['producto', 'servicio'])->default('producto')->after('color');
    });
}

public function down(): void
{
    Schema::table('categorias', function (Blueprint $table) {
        $table->dropColumn('tipo');
    });
}
};
