<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductBuyerResponsesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('product_buyer_responses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('product_id');
            $table->unsignedBigInteger('user_id');
            $table->tinyInteger('seller_type');
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 8);
            $table->text('address');
            $table->integer('quantity');
            $table->decimal('price', 10, 2);
            $table->integer('response_status')->default(0)->comment('0->request recieved, 1->request accepted, 2->request in process, 3->request under plasso, 4->delivery in process, 5->delivery initiated, 6->delivery completed, 7->request completed');
            $table->decimal('negotiated_price', 10, 2)->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('request_in_process')->nullable();
            $table->dateTime('in_processing')->nullable()->comment('under plasso');
            $table->dateTime('delivery_in_process')->nullable();
            $table->dateTime('delivery_initiated')->nullable();
            $table->dateTime('delivery_completed')->nullable();
            $table->dateTime('request_completed')->nullable();
            $table->boolean('is_seller_assigned')->default(0);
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
        Schema::dropIfExists('product_buyer_responses');
    }
}
