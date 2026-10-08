<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerRequestLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_request_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_product_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->tinyInteger('action_type')->comment('1=>validity change,2=>accept,3=>pick,4=>complete,5=>reject');
            $table->string('reason');
            $table->timestamps();
            $table->foreign('seller_product_id')->references('id')->on('seller_products')->cascadeOnDelete();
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
        Schema::dropIfExists('seller_request_logs');
    }
}
