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
        Schema::create('user_transactions', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('from_user_id')->index();
            $table->bigInteger('to_user_id')->index();
            $table->string('email_to')->index();
            $table->string('email_from')->index();
            $table->string('name_to')->index();
            $table->string('name_from')->index();
            $table->decimal('before_balance_from', 16, 8);
            $table->decimal('after_balance_from', 16, 8);
            $table->decimal('before_balance_to', 16, 8);
            $table->decimal('after_balance_to', 16, 8);
            $table->decimal('amount', 16, 8);
            $table->integer('currency_id')->unsigned()->index()->nullable();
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
        Schema::dropIfExists('user_transactions');
    }
};
