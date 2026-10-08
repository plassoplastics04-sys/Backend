<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScrapFormLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrap_form_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scrap_form_id');
            $table->unsignedBigInteger('admin_id');
            $table->string('old_scrap_form_name');
            $table->string('old_description');
            $table->string('old_image')->nullable();
            $table->tinyInteger('action_type');
            $table->timestamps();
            $table->foreign('scrap_form_id')->references('id')->on('scrap_forms');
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
        Schema::dropIfExists('scrap_form_logs');
    }
}
