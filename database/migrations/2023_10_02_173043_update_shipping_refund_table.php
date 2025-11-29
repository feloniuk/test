<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateShippingRefundTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        DB::table('shipping_refund')->truncate();

        DB::table('shipping_refund')->insert([
            'name' => 'Seller covers return shipping.',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('shipping_refund')->insert([
            'name' => 'Customer covers return shipping.',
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
    }
}
