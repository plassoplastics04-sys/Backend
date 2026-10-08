<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerRatingAndReviewsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_rating_and_reviews', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('seller_product_id');
            $table->decimal('transaction',2,1)->nullable();
            $table->decimal('quality_of_order',2,1)->nullable();
            $table->decimal('delivery',2,1)->nullable();
            $table->decimal('others',2,1)->nullable();
            $table->string('review')->nullable();
            $table->decimal('rating',2,1);
            $table->timestamps();
            $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
            $table->foreign('seller_product_id')->references('id')->on('seller_products')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_rating_and_reviews');
    }
}
