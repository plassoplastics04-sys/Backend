<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerDeliveryTermsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_delivery_terms', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_seller_response_id');
            $table->string('delivery_step');
            $table->dateTime('scheduled_date');
            $table->decimal('scheduled_amount',10,2);
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->text('remarks');
            $table->timestamps();
            $table->foreign('order_seller_response_id')->references('id')->on('order_seller_responses')->cascadeOnDelete();
            $table->foreign('admin_id')->references('id')->on('admins')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_delivery_terms');
    }
}
