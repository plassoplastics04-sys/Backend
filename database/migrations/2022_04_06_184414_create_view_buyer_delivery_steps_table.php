<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateViewBuyerDeliveryStepsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('view_buyer_delivery_steps', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->tinyInteger('step')->comment('1=>vehicle reaching at warehouse status,2=>vehilcle loading status,3=>vehicle left status,4=>vehicle reaching status,5=>vehicle unloading status');
            $table->tinyInteger('type')->comment('1=>plasso,2=>other');
            $table->boolean('status')->default(1);
            $table->timestamps();
            $table->foreign('request_id')->references('id')->on('requests')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('view_buyer_delivery_steps');
    }
}
