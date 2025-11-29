<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePackagingsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('packagings', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->bigInteger('vendor_id')->nullable()->index('packagings_vendor_id_foreign_idx');
            $table->string('name');
            $table->decimal('width', 20, 6)->nullable();
            $table->decimal('height', 20, 6)->nullable();
            $table->decimal('depth', 20, 6)->nullable();
            $table->decimal('price', 20, 6)->nullable();
            $table->string('status')->nullable();
            $table->string('image')->nullable();
            $table->softDeletes();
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
        Schema::dropIfExists('packagings');
    }
}
