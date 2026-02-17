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
        Schema::table('codigo_promocionals', function (Blueprint $table) {
            $table->enum('tipo', ['fijo', 'porcentaje'])->default('fijo')->after('codigo');
        });
    }
    
    public function down(): void
    {
        Schema::table('codigo_promocionals', function (Blueprint $table) {
            $table->dropColumn('tipo');
        });
    }
    
};
