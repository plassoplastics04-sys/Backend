<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerProductLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_product_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_product_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->tinyInteger('action_type')->comment('0=>initiate sample,1=>sample status,2=>negotiation status,
                                3=>create po,4=>po status,5=>pick up status,6=>payment status,7=>view');
            $table->string('reason')->nullable();
            $table->timestamps();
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
        Schema::dropIfExists('seller_product_logs');
    }
}
