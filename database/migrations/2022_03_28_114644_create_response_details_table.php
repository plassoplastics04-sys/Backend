<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateResponseDetailsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('response_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->text('scrap_color');
            $table->unsignedBigInteger('scrap_type_id');
            $table->unsignedBigInteger('scrap_form_id');
            $table->text('supply_type');
            $table->boolean('wash_type')->nullable()->comment('0=>unwashed,1=>washed');
            $table->decimal('moisture', 5, 2)->nullable()->comment('moisture % in case of wash');
            $table->decimal('shortage', 5, 2)->nullable()->comment('shortage % in case of unwash');
            $table->longText('application')->nullable();
            $table->string('additional_information')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 8);
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->bigInteger('pincode');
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
        Schema::dropIfExists('response_details');
    }
}
