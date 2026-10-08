<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerQueryResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buyer_query_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('buyer_query_id');
            $table->mediumText('response');
            $table->unsignedBigInteger('responed_by');
            $table->timestamps();
            $table->foreign('buyer_query_id')->references('id')->on('buyer_queries')->cascadeOnDelete();
            $table->foreign('responed_by')->references('id')->on('admins')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('buyer_query_responses');
    }
}
