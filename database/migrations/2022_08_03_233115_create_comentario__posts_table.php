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
        Schema::create('comentario_posts', function (Blueprint $table) {
            $table->increments('id_comentario');
            $table->unsignedBigInteger('usuario')->nullable();
            $table->foreign('usuario')->references('id')->on('users');
            $table->text('mensaje');
            $table->dateTime('fecha_hora');
            $table->unsignedInteger('post')->nullable();
            $table->foreign('post')->references('id_post')->on('posts');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('comentario__posts');
    }
};
