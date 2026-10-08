<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateBuyerPaymentHistoriesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('buyer_payment_histories', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('order_id');
            $table->string('paid_to');
            $table->string('receiver_bank_name')->nullable();
            $table->string('receiver_account_holder_name')->nullable();
            $table->string('receiver_account_number')->nullable();
            $table->string('receiver_bank_ifsc')->nullable();
            $table->string('payer_bank_name')->nullable();
            $table->string('payer_account_holder_name')->nullable();
            $table->string('payer_account_number')->nullable();
            $table->string('payer_bank_ifsc')->nullable();
            $table->date('payment_date');
            $table->decimal('amount',9,2);
            $table->string('payment_method');
            $table->text('transaction_id')->nullable();
            $table->unsignedBigInteger('accepted_by');
            $table->timestamps();
            $table->foreign('order_id')->references('id')->on('orders')->cascadeOnDelete();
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
        Schema::dropIfExists('buyer_payment_histories');
    }
}
