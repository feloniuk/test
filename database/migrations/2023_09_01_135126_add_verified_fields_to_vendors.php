<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVerifiedFieldsToVendors extends Migration
{
    public function up()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->boolean('id_verified')->default(false);
            $table->boolean('phone_verified')->default(false);
            $table->boolean('address_verified')->default(false);
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('id_verified');
            $table->dropColumn('phone_verified');
            $table->dropColumn('address_verified');
        });
    }
}
