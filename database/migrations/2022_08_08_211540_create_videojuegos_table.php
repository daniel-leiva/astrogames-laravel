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
        Schema::create('videojuegos', function (Blueprint $table) {
            $table->increments('id_videojuego');
            $table->string('nombre', 50);
            $table->unsignedInteger('genero')->nullable();
            $table->foreign('genero')->references('id_genero')->on('genero_vjs');
            $table->unsignedInteger('clasificacion')->nullable();
            $table->foreign('clasificacion')->references('id_clasificacion')->on('clasificacion_vjs');
            $table->unsignedInteger('plataforma')->nullable();
            $table->foreign('plataforma')->references('id_plataforma')->on('plataforma_vjs');
            $table->unsignedInteger('desarrollador')->nullable();
            $table->foreign('desarrollador')->references('id_desarrollador')->on('desarrollador_vjs');
            $table->dateTime('fecha_lanzamiento');
            $table->unsignedInteger('idioma')->nullable();
            $table->foreign('idioma')->references('id_idioma')->on('idioma_vjs');
            $table->decimal('precio', $precision = 8, $scale = 2);
            $table->integer('calificacion');
            $table->text('sipnosis');
            $table->unsignedInteger('tipo_lista')->nullable();
            $table->foreign('tipo_lista')->references('id_tipo_lista')->on('tipo_lista_vjs');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('videojuegos');
    }
};
