<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('premium_tool_transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('vendor_id');
            $table->bigInteger('premium_tool_id');
            $table->decimal('total', 16, 8);
            $table->decimal('commission', 16, 8);
            $table->decimal('paid', 16, 8);
            $table->string('payment_status', 15)->default('Unpaid');
            $table->timestamp('trial_period')->nullable();
            $table->timestamps();

            $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
            $table->foreign('premium_tool_id')->references('id')->on('premium_tools')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('premium_tool_transactions');
    }
};
