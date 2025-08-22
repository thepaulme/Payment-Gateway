<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePaymentsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('gateway'); // 'gateway1' или 'gateway2'
            $table->integer('gateway_payment_id'); // payment_id / invoice
            $table->string('status');
            $table->integer('amount');
            $table->integer('amount_paid')->default(0);
            $table->timestamp('status_changed_at');
            $table->timestamps();

            $table->index(['gateway', 'gateway_payment_id']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('payments');
    }
}
