<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBannersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('description');
            $table->tinyInteger('user_type')->comment('1=>seller,2=>buyer');
            $table->tinyInteger('badge_type')->nullable();
            $table->string('file')->comment('image/video');           
            $table->tinyInteger('file_type')->comment('1=>image,2=>video')->nullable();
            $table->date('start_date');
            $table->date('end_date');
            $table->boolean('status')->default('1')->comment('0=>inactive,1=>active');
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
        Schema::dropIfExists('banners');
    }
}
