<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateScrapFormsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('scrap_forms', function (Blueprint $table) {
            $table->id();
            $table->string('scrap_form_name');
            $table->string('application')->nullable();
            $table->longText('description');
            $table->string('image')->nullable();
            $table->boolean('status')->default(1)->comment('0=>inactive,1=>active');            
            $table->timestamps();;
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('scrap_forms');
    }
}
