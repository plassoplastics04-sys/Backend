<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerAllotedBadgesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buyer_alloted_badges', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('buyer_badge_id');
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('alloted_by');
            $table->timestamps();
            $table->foreign('buyer_badge_id')->references('id')->on('buyer_badges')->cascadeOnDelete();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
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
        Schema::dropIfExists('buyer_alloted_badges');
    }
}
