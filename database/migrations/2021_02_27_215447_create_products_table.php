<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateProductsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_custom_id')->nullable();
            $table->unsignedBigInteger('seller_id')->nullable();
            $table->unsignedBigInteger('scrap_type_id');            
            $table->text('scrap_color');
            $table->text('condition_of_scrap');
            $table->text('supply_type');
            $table->unsignedBigInteger('seller_product_id')->nullable();
            $table->string('application')->nullable();
            $table->decimal('quantity',6,1)->nullable();
            $table->unsignedBigInteger('quantity_unit_id');
            $table->decimal('available_quantity',6,1)->nullable();            
            $table->decimal('sold_quantity',6,1)->nullable();            
            $table->boolean('wash_type')->comment('1=>washed,0=>unwashed');
            $table->decimal('moisture',5,2)->nullable()->comment('moisture  % in case of wash');
            $table->decimal('shortage',5,2)->nullable()->comment('shortage  % in case of unwash');
            $table->decimal('price',9,2);
            $table->decimal('expected_price',9,2)->nullable(); 
            $table->decimal('paid_amount',9,2)->nullable();
            $table->decimal('remaining_amount',9,2)->nullable();
            $table->decimal('per_unit_price',9,2);
            $table->string('additional_information')->nullable();
            $table->tinyInteger('status')->default(0)->comment('0=>inactive,1=>active,2=>rejected');
            $table->tinyInteger('product_status')->default(1);
            $table->boolean('sale_status')->default(0);
            $table->tinyInteger('product_type')->default(1)->comment('1=>seller,2=>admin');
            $table->tinyInteger('payment_status')->default(0)->comment('0=>not paid,1=>paid,2=>partial paid');
            $table->dateTime('validity')->nullable();
            $table->dateTime('accepted_at')->nullable();
            $table->dateTime('rejected_at')->nullable();
            $table->dateTime('dispatched_on')->nullable();
            $table->dateTime('completed_on')->nullable();
            $table->decimal('latitude',10,7);
            $table->decimal('longitude',10,8);
            $table->unsignedBigInteger('added_by')->nullable()->comment('when admin add product');
            $table->timestamps();
            $table->foreign('seller_id')->references('id')->on('sellers')->onDelete('cascade');
            $table->foreign('scrap_type_id')->references('id')->on('scrap_types')->onDelete('cascade');
            //$table->foreign('scrap_type_color_id')->references('id')->on('scrap_type_colors')->onDelete('cascade');
            $table->foreign('seller_product_id')->references('id')->on('seller_products')->cascadeOnDelete();
            $table->foreign('added_by')->references('id')->on('admins')->cascadeOnDelete();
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
        Schema::dropIfExists('products');
    }
}
