<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRequestLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('response_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->tinyInteger('action_type')->comment('1=>accept,2=>initiate sample,3=>sample status,4=>negotiation,5=>create po,6=>po status,7=>pickup status,8=>payment status');
            $table->string('reason');
            $table->timestamps();
            $table->foreign('request_id')->references('id')->on('requests')->cascadeOnDelete();
            $table->boolean('is_accepted')->default(1)->comment('1=>accepted,0=>rejected');
           
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('response_logs');
    }
}
