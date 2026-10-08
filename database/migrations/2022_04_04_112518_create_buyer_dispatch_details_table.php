<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerDispatchDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buyer_dispatch_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('buyer_dispatch_step_id');
            $table->tinyInteger('step')->comment('1=>vehicle reaching at warehouse status,2=>vehilcle loading status,3=>vehicle left status,4=>vehicle reaching status,5=>vehicle unloading status');
            $table->string('vehicle_type')->nullable();
            $table->string('vehicle_no')->nullable();
            $table->string('driver_name')->nullable();
            $table->string('driver_mobile_no')->nullable();
            $table->text('vehicle_location')->nullable();
            $table->dateTime('date')->nullable();
            $table->string('time')->nullable();
            $table->dateTime('exp_complete_date')->nullable()->comment('Expected and Complete Date');
            $table->string('exp_complete_time')->nullable()->comment('Expected and Complete Time');
            $table->text('reason')->nullable();
            $table->timestamps();
            $table->foreign('buyer_dispatch_step_id')->references('id')->on('buyer_dispatch_steps')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buyer_dispatch_details');
    }
}
