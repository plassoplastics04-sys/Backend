<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminSellerResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admin_seller_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_product_id');
            $table->mediumText('response');
            $table->unsignedBigInteger('responed_by');
            $table->timestamps();
            $table->foreign('seller_product_id')->references('id')->on('seller_products')->cascadeOnDelete();
            $table->foreign('responed_by')->references('id')->on('admins')->cascadeOnDelete();
      
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admin_seller_responses');
    }
}
