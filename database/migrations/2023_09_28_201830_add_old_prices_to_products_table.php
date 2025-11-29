<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddOldPricesToProductsTable extends Migration
{
    public function up()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->decimal('old_regular_price', 16, 8)->nullable()->index();
            $table->decimal('old_sale_price', 16, 8)->nullable()->index();
        });
    }

    public function down()
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropColumn('old_regular_price');
            $table->dropColumn('old_sale_price');
        });
    }
}

