<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateOrdersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();            
            $table->unsignedBigInteger('user_id')->comment('user_id=>buyer_id'); 
            $table->unsignedBigInteger('product_id')->nullable();                  
            $table->decimal('quantity',6,1);
            $table->unsignedBigInteger('quantity_unit_id');           
            $table->boolean('credit_option')->default(0)->comment('0=>not selected,1=>selected');
            $table->decimal('price',9,2)->nullable(); 
            $table->decimal('expected_price',9,2)->nullable(); 
            $table->decimal('paid_amount',9,2)->nullable();
            $table->decimal('remaining_amount',9,2)->nullable();
            $table->tinyInteger('status')->default(0);
            $table->tinyInteger('order_status')->default(1);
            $table->tinyInteger('order_type')->comment('product=>1,custom=>2');
            $table->unsignedBigInteger('scrap_type_id')->nullable();
            $table->text('scrap_color');
            $table->text('condition_of_scrap');
            $table->text('supply_type');
            $table->boolean('wash_type')->nullable()->comment('0=>unwashed,1=>washed');
            $table->decimal('moisture',5,2)->nullable()->comment('moisture  % in case of wash');
            $table->decimal('shortage',5,2)->nullable()->comment('shortage  % in case of unwash');
            $table->string('application')->nullable();
            $table->string('additional_information')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('dispatched_on')->nullable();
            $table->dateTime('completed_on')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->string('rejection_reason')->nullable();
            $table->tinyInteger('payment_status')->default(0)->comment('0=>not paid,1=>paid,2=>partial paid');
            $table->decimal('latitude',10,7);
            $table->decimal('longitude',10,8);    
            $table->string('state')->nullable();
            $table->string('city')->nullable();
            $table->string('address')->nullable();
            $table->bigInteger('pincode');
            $table->timestamps();
            $table->foreign('product_id')->references('id')->on('products')->cascadeOnDelete();
            $table->foreign('scrap_type_id')->references('id')->on('scrap_types')->cascadeOnDelete();
           // $table->foreign('scrap_type_color_id')->references('id')->on('scrap_type_colors')->cascadeOnDelete();      
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();
            $table->foreign('quantity_unit_id')->references('id')->on('quantity_units')->cascadeOnDelete();

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('orders');
    }
}
