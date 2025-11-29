<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePersonnelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('personnels', function (Blueprint $table) {
            $table->id();
            $table->bigInteger('vendor_id');
            $table->bigInteger('user_id');
            $table->string('name')->index()->unique();
            $table->string('email', 100)->nullable()->index()->unique();
            $table->boolean('profile')->default(false);
            $table->boolean('withdrawal')->default(false);
            $table->boolean('refund')->default(false);
            $table->boolean('shipping')->default(false);
            $table->boolean('orders')->default(false);
            $table->boolean('products')->default(false);
            $table->boolean('transactions')->default(false);
            $table->boolean('coupons')->default(false);
            $table->boolean('personnel')->default(false);
            $table->timestamps();

             $table->foreign('vendor_id')->references('id')->on('vendors')->onDelete('cascade');
             $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('personnels');
    }
}

