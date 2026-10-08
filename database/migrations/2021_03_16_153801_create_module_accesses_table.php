<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateModuleAccessesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('module_accesses', function (Blueprint $table) {
            $table->id();            
            $table->unsignedBigInteger('admin_role_id');
            $table->unsignedBigInteger('module_id');
            $table->unsignedBigInteger('access_id');
            $table->boolean('status')->default(1);
            $table->timestamps();

            $table->foreign('admin_role_id')->references('id')->on('admin_roles')->cascadeOnDelete();
            $table->foreign('module_id')->references('id')->on('modules')->cascadeOnDelete();
            $table->foreign('access_id')->references('id')->on('accesses')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('module_accesses');
    }
}
