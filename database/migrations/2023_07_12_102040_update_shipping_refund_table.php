<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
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
        DB::table('shipping_refund')->truncate();

        DB::table('shipping_refund')->insert([
            'name' => 'Seller pays for return shipping.',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('shipping_refund')->insert([
            'name' => 'Buyer pays for return shipping.',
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
        Schema::table('shipping_refund', function (Blueprint $table) {
            //
        });
    }
};
