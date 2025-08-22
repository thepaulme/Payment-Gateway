<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePaymentGatewayLimitsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payment_gateway_limits', function (Blueprint $table) {
            $table->id();
            $table->string('gateway'); // 'gateway1' или 'gateway2'
            $table->integer('daily_limit');
            $table->integer('current_daily_amount')->default(0);
            $table->date('last_reset_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique('gateway');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payment_gateway_limits');
    }
}
