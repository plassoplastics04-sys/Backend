<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerAllotedBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_alloted_badges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_badge_id');
            $table->unsignedBigInteger('seller_id');
            $table->unsignedBigInteger('alloted_by');
            $table->timestamps();

            $table->foreign('seller_badge_id')->references('id')->on('seller_badges')->cascadeOnDelete();
            $table->foreign('seller_id')->references('id')->on('sellers')->cascadeOnDelete();
            $table->foreign('alloted_by')->references('id')->on('admins')->cascadeOnDelete();
            
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_alloted_badges');
    }
}
