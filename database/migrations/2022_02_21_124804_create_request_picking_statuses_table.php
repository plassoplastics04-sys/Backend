<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestPickingStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('request_picking_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_seller_response_id');
            $table->dateTime('date');
            $table->dateTime('time');
            $table->text('order_picked_by_details');
            $table->string('location_of_scrap');
            $table->decimal('latitude_of_scrap',10,7);
            $table->decimal('longitude_of_scrap',10,8);
            $table->string('location_of_delivery');
            $table->decimal('latitude_of_delivery',10,7);
            $table->decimal('longitude_of_delivery',10,8);  
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->string('vechicle_type');
            $table->string('vechicle_number');
            $table->string('driver_name');
            $table->bigInteger('driver_mobile_no'); 
            $table->text('reason');
            $table->timestamps();
            $table->foreign('order_seller_response_id')->references('id')->on('order_seller_responses')->cascadeOnDelete();
            $table->foreign('admin_id')->references('id')->on('admins')->cascadeOnDelete();
        });
    }

    /**x
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('request_picking_statuses');
    }
}
