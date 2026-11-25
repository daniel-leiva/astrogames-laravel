<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->increments('id_evento');
            $table->unsignedInteger('categoria')->nullable();
            $table->foreign('categoria')->references('id_categoria')->on('categorias');
            $table->string('titulo', 50);
            $table->string('subtitulo', 50);
            $table->dateTime('fecha_hora');
            $table->text('descripcion');
            $table->string('direccion', 50);
            $table->text('nota');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('eventos');
    }
};
