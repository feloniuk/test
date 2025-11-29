<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('country_user');
            $table->dropColumn('state_user');
            $table->dropColumn('city_user');
            $table->dropColumn('post_code_user');

            $table->string('country', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('post_code', 10)->nullable();
        });
    }

    public function down()
    {
        //
    }
}
