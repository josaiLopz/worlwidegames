<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePedidosTable extends Migration
{

    public function up()
    {
        Schema::create('pedidos', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('estado')->default('pagado');
            $table->date('fecha')->default(now());
            $table->unsignedBigInteger('user_id');
            $table->timestamps();
            $table->foreign('user_id')->references('id')->on('users');

        });
    }
    // public function up()
    // {
    //     Schema::create('pedidos', function (Blueprint $table) {
    //         $table->id();
    //         $table->unsignedBigInteger('user_id');  // Relación con users
    //         $table->string('estado');
    //         $table->date('fecha');
    //         $table->timestamps();

    //         // Definimos la clave foránea user_id que referencia id en users
    //         $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
    //     });
    // }

    // public function down()
    // {
    //     Schema::dropIfExists('pedidos');
    // }
}
