<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminSellerRatingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_seller_ratings', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('request_id');
            $table->decimal('good_price', 2, 1)->nullable();
            $table->decimal('payment', 2, 1)->nullable();
            $table->decimal('attitude', 2, 1)->nullable();
            $table->decimal('professionalism', 2, 1)->nullable();
            $table->decimal('others', 2, 1)->nullable();
            $table->string('review')->nullable();
            $table->decimal('rating', 2, 1);
            $table->unsignedBigInteger('rated_by')->nullable();
            $table->timestamps();
            $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
            $table->foreign('request_id')->references('id')->on('requests')->cascadeOnDelete();
            $table->foreign('rated_by')->references('id')->on('admins')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_seller_ratings');
    }
}
