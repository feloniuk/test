<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddPolicyShippingRecord extends Migration
{
    public function up()
    {
        DB::table('policy_shippings')->insert([
            'vendor_id' => 1,
        ]);
    }

    public function down()
    {
    }
}
