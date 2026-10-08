<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use phpDocumentor\Reflection\Types\Nullable;

class CreateRequestsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('requests', function (Blueprint $table) {
            $table->id();
            $table->string('product_code')->nullable()->comment('when admin add product');
            $table->unsignedBigInteger('user_id')->nullable()->comment('user_id,seller_id,admin_id');
            $table->tinyInteger('user_type')->comment('1=>seller,2=>buyer,3=admin');
            $table->tinyInteger('request_type')->comment('1=>request,2=>response');
            $table->tinyInteger('requested_to')->comment('1=>seller,2=>buyer')->nullable();
            $table->unsignedBigInteger('request_id')->nullable()->comment('when someone response on request');
            $table->decimal('quantity', 6, 1);
            $table->decimal('remaining_quantity', 6, 1)->nullable();
            $table->unsignedBigInteger('quantity_unit_id');
            $table->boolean('credit_option')->default(0)->comment('0=>not selected,1=>selected');
            $table->decimal('price', 9, 2)->nullable();
            $table->decimal('plasso_price', 9, 2)->nullable();
            $table->decimal('expected_price', 9, 2)->nullable();
            $table->decimal('final_price_seller', 9, 2)->nullable();
            $table->decimal('final_price_buyer', 9, 2)->nullable();
            $table->decimal('paid_amount', 9, 2)->nullable();
            $table->decimal('remaining_amount', 9, 2)->nullable();
            $table->tinyInteger('status')->default(0);
            $table->boolean('post_status')->default(0)->comment('0=>not show on market place,1=>show on market place');
            $table->tinyInteger('request_status')->default(1);
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('in_process')->nullable();
            $table->dateTime('under_plasso')->nullable();
            $table->dateTime('delivery_initiated')->nullable();
            $table->dateTime('completed_on')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->boolean('is_sold')->default(0);
            $table->boolean('product_type')->default(1)->comment('0=>market place ,1=>custom request');
            $table->decimal('longitude', 10, 8);
            $table->tinyInteger('payment_status')->default(0)->comment('0=>not paid,1=>paid,2=>partial paid');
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
        Schema::dropIfExists('requests');
    }
}
