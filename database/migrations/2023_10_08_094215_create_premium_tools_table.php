<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePremiumToolsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('premium_tools', function (Blueprint $table) {
            $table->bigInteger('id', true);
            $table->string('name');
            $table->text('description');
            $table->decimal('price', 16, 8)->nullable()->index();
            $table->integer('stock_limit')->nullable();
            $table->integer('type')->nullable();
            $table->string('status', 15)->default('Inactive')->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('premium_tools');
    }
}

