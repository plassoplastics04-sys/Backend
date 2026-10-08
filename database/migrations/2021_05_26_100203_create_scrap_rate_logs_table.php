<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScrapRateLogsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrap_rate_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scrap_rate_id');
            $table->unsignedBigInteger('admin_id');
            $table->unsignedBigInteger('old_unit_id');
            $table->unsignedBigInteger('old_scrap_type_id');
            $table->string('old_application')->nullable();
            $table->decimal('old_plasso_rate',9,2);
            $table->decimal('old_international_rate',9,2);
            $table->tinyInteger('action_type');
            $table->timestamps();
            $table->foreign('scrap_rate_id')->references('id')->on('scrap_rates');
            $table->foreign('old_scrap_type_id')->references('id')->on('scrap_types');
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
        Schema::dropIfExists('scrap_rate_logs');
    }
}
