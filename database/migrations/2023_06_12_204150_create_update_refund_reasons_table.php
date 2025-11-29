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
        DB::table('refund_reasons')->insert([
            'name' => 'Changed my mind about buying',
            'status' => 'Active',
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
        DB::table('refund_reasons')->where('name', 'Changed my mind about buying')->delete();
        DB::table('refund_reasons')->where('status', 'Active')->delete();
    }
};
