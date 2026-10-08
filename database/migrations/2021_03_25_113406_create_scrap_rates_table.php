<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScrapRatesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrap_rates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('scrap_type_id');
            $table->unsignedBigInteger('unit');
            $table->string('application');
            $table->decimal('plasso_rate',9,2);
            $table->decimal('international_rate',9,2);
            $table->timestamps();
            $table->foreign('scrap_type_id')->references('id')->on('scrap_types')->cascadeOnDelete();
            $table->foreign('unit')->references('id')->on('quantity_units')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scrap_rates');
    }
}
