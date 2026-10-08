<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateAdminsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->bigInteger('mobile_no')->nullable();
            $table->unsignedBigInteger('role_id');
            $table->string('image')->nullable();
            $table->string('chat_id')->nullable();
            $table->dateTime('login_at')->nullable();
            $table->tinyInteger('status')->default(1)->comment('0=>inactive,1=>active');
            $table->rememberToken();
            $table->timestamps();
            $table->foreign('role_id')->references('id')->on('admin_roles')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('admins');
    }
}
