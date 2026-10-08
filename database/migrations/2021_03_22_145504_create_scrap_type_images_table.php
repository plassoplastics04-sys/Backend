<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScrapTypeImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrap_type_images', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scrap_type_id')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
            $table->foreign('scrap_type_id')->references('id')->on('scrap_types')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scrap_type_images');
    }
}
