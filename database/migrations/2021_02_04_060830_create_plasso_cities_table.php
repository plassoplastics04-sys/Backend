<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlassoCitiesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('plasso_cities', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('plasso_state_id');
            $table->string('city_name');
            $table->timestamps();
            $table->foreign('plasso_state_id')->references('id')->on('plasso_states')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plasso_cities');
    }
}
