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
        Schema::create('currency_courses', function (Blueprint $table) {
            $table->id();
            $table->char('base_currency',100);
            $table->char('converted_currency',100);
            $table->decimal('exchange_rate',16,8);
            $table->decimal('index_value',16,8);
            $table->timestamp('last_update')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('currency_courses');
    }
};
