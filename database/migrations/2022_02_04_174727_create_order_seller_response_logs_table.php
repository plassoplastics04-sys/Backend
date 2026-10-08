<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrderSellerRequestLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('order_seller_response_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_seller_response_id');
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->tinyInteger('action_type')->comment('1=>accept,2=>reject');
            $table->string('reason');
            $table->timestamps();
            $table->foreign('order_seller_response_id')->references('id')->on('order_seller_responses')->cascadeOnDelete();
            $table->foreign('admin_id')->references('id')->on('admins')->cascadeOnDelete();
            $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('order_seller_response_logs');
    }
}
