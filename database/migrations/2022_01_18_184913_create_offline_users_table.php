<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOfflineUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('offline_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('company_name');
            $table->bigInteger('mobile_no')->unique(); 
            $table->tinyInteger('business_type')->nullable();
            $table->string('image')->nullable();
            $table->string('pan_no')->nullable();
            $table->string('gst_no')->nullable();              
            $table->string('password')->nullable();
            $table->boolean('status')->default(0)->comment('0=>inactive,1=>active,2=>rejected');
            $table->boolean('account_type')->default(1)->comment('1=>new,0=>existing');
            $table->decimal('latitude',10,7);
            $table->decimal('longitude',10,8);           
            $table->string('chat_id')->nullable();
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();           
            $table->tinyInteger('user_type');
            $table->boolean('credit_option')->default(0)->comment('0=>inactive,1=>active');
            $table->bigInteger('pincode')->nullable();
            $table->boolean('notification_status')->default(0)->comment('0=>not-seen,1=>seen');          
            $table->string('device_token')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->dateTime('accepted_at')->nullable();            
            $table->dateTime('rejected_at')->nullable();
            $table->text('rejection_reason')->nullable();           
            $table->rememberToken();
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
        Schema::dropIfExists('offline_users');
    }
}
