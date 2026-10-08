<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIsAcceptedToSellerRequestLogs extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('seller_request_logs', function (Blueprint $table) {
            $table->tinyInteger('is_accepted')->nullable()->comment('0=>reject,1=>accept');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('seller_request_logs', function (Blueprint $table) {
            $table->dropColumn('is_accepted');
        });
    }
}
