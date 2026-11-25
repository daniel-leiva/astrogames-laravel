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
        Schema::create('multimedia_reviews', function (Blueprint $table) {
            $table->increments('id_multimedia');
            $table->string('nombre', 50);
            $table->string('url', 500);
            $table->unsignedInteger('review')->nullable();
            $table->foreign('review')->references('id_review')->on('reviews');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('multimedia__reviews');
    }
};
