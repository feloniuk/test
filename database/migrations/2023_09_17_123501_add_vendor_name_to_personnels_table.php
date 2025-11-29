<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVendorNameToPersonnelsTable extends Migration
{
    public function up()
    {
        Schema::table('personnels', function (Blueprint $table) {
            $table->string('vendor_name')->nullable();
        });
    }

    public function down()
    {
        Schema::table('personnels', function (Blueprint $table) {
            $table->dropColumn('vendor_name');
        });
    }
}
