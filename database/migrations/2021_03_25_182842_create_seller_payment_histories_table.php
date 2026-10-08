<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerPaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_payment_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('seller_product_id');
            $table->date('payment_date');
            $table->string('sold_by');
            $table->string('receiver_bank_name')->nullable();
            $table->string('receiver_account_holder_name')->nullable();
            $table->string('receiver_account_number')->nullable();
            $table->string('receiver_bank_ifsc')->nullable();
            $table->string('payer_bank_name')->nullable();
            $table->string('payer_account_holder_name')->nullable();
            $table->string('payer_account_number')->nullable();
            $table->string('payer_bank_ifsc')->nullable();
            $table->string('billing_address')->nullable();
            $table->string('shipping_address')->nullable();
            $table->decimal('amount',9,2);
            $table->string('payment_method');
            $table->text('transaction_id')->nullable();
            $table->unsignedBigInteger('accepted_by');
            $table->timestamps();
            $table->foreign('seller_product_id')->references('id')->on('seller_products')->cascadeOnDelete();
            $table->foreign('accepted_by')->references('id')->on('admins')->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_payment_histories');
    }
}
