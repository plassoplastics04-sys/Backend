<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSellerResponseImagesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_seller_response_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('order_seller_response_id')->constrained('order_seller_responses')->cascadeOnDelete();
            $table->string('image');
            $table->timestamps();
            // $table->foreign('order_seller_response_id')->references('id')->on('order_seller_responses')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_seller_response_images');
    }
}
