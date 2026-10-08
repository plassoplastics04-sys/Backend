<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerAdminPosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_admin_pos', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->dateTime('po_date');
            $table->string('po_number');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->foreign('request_id')->references('id')->on('requests')->cascadeOnDelete();
            $table->boolean('is_accepted')->default(1)->comment('1=>accepted,0=>rejected');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_admin_pos');
    }
}
