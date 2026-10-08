<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateSellerAdminPaymentStatusesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('seller_admin_payment_statuses', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('request_id');
            $table->unsignedBigInteger('admin_id')->comment('action taken by');
            $table->dateTime('date');
            $table->string('time');
            $table->text('order_picked_by_details');
            $table->dateTime('due_date')->nullable();
            $table->decimal('due_amount', 10, 2)->nullable();
            $table->dateTime('payment_date')->nullable();
            $table->text('payment_mode')->nullable();
            $table->decimal('paid_amount', 10, 2)->nullable();
            $table->text('bank_name')->nullable();
            $table->string('reference_number')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->foreign('request_id')->references('id')->on('requests')->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('seller_admin_payment_statuses');
    }
}
