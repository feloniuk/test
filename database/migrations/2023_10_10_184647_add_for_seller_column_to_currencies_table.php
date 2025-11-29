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
        Schema::table('currencies', function (Blueprint $table) {
            if(!Schema::hasColumn('currencies', 'for_seller')) {
                $table->boolean('for_seller')->default(false);
            }

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('currencies', function (Blueprint $table) {
            if(Schema::hasColumn('currencies', 'for_seller')) {
                $table->dropColumn('for_seller');
            }

        });
    }
};
