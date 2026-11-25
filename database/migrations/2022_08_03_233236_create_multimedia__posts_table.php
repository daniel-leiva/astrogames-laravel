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
        Schema::create('multimedia_posts', function (Blueprint $table) {
            $table->increments('id_multimedia');
            $table->string('nombre', 50);
            $table->string('url', 500);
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
        Schema::dropIfExists('multimedia__posts');
    }
};
