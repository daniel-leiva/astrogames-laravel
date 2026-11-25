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
        Schema::create('reviews', function (Blueprint $table) {
            $table->increments('id_review');
            $table->unsignedBigInteger('autor')->nullable();
            $table->foreign('autor')->references('id')->on('users');
            $table->dateTime('fecha_hora');
            $table->unsignedInteger('categoria')->nullable();
            $table->foreign('categoria')->references('id_categoria')->on('categorias');
            $table->string('titulo', 50);
            $table->string('subtitulo', 50);
            $table->text('entradilla');
            $table->text('cuerpo');
            $table->text('conclusion');
            $table->integer('calificacion');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('reviews');
    }
};
