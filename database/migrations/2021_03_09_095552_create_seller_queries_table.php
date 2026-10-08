<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerQueriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_queries', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->string('name');
            $table->string('email');
            $table->bigInteger('mobile_no');
            $table->longText('query');
            $table->longText('response')->nullable();
            $table->unsignedBigInteger('responed_by')->nullable()->comment('admin/subadmin id');
            $table->boolean('call_opted')->default(0)->comment('0=>no,1=>yes');  
            $table->dateTime('call_opted_time')->nullable(); 
            $table->timestamps();
            $table->foreign('seller_id')->references('id')->on('sellers');
            $table->foreign('responed_by')->references('id')->on('admins');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_queries');
    }
}
