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
        DB::table('order_statuses')->insert([
            'name' => 'Received',
            'slug' => 'received',
            'payment_scenario' => 'paid',
            'color' => '#00b14f',
            'is_default' => '0',
            'order_by' => '9',
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        DB::table('order_statuses')->where('name', 'Received')->delete();
        DB::table('order_statuses')->where('slug', 'received')->delete();
        DB::table('order_statuses')->where('payment_scenario', 'paid')->delete();
        DB::table('order_statuses')->where('color', '#00b14f')->delete();
        DB::table('order_statuses')->where('is_default', '0')->delete();
        DB::table('order_statuses')->where('order_by', '9')->delete();
    }
};
