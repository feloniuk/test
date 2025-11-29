<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsToVendorsTable extends Migration
{
    public function up()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->boolean('certifikate_l')->default(false);
            $table->boolean('property_tax_receipt')->default(false);
            $table->boolean('irs_ein')->default(false);
        });
    }

    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            $table->dropColumn('certifikate_l');
            $table->dropColumn('property_tax_receipt');
            $table->dropColumn('irs_ein');
        });
    }
}
