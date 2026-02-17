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
        Schema::table('productos', function (Blueprint $table) {
            $table->unsignedBigInteger('cuenta_receptora_id')->nullable()->after('categoria_id');
            $table->foreign('cuenta_receptora_id')->references('id')->on('cuentas_receptoras')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('productos', function (Blueprint $table) {
            $table->dropForeign(['cuenta_receptora_id']);
            $table->dropColumn('cuenta_receptora_id');
        });
    }
};
