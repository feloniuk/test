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
        Schema::table('vendors', function (Blueprint $table) {
            if(!Schema::hasColumn('vendors', 'currency_id'))
                $table->integer('currency_id')->default(\App\Models\Currency::getDefault()->id);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('vendors', function (Blueprint $table) {
            if(Schema::hasColumn('vendors', 'currency_id'))
                $table->dropColumn('currency_id');
        });
    }
};
