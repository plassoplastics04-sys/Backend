<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateQuantityUnitLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('quantity_unit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('quantity_unit_id');
            $table->unsignedBigInteger('admin_id');
            $table->string('old_unit_name');
            $table->tinyInteger('action_type');
            $table->timestamps();
            $table->foreign('quantity_unit_id')->references('id')->on('quantity_units');
            $table->foreign('admin_id')->references('id')->on('admins');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('quantity_unit_logs');
    }
}
