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
        DB::table('menu_items')->insert([
            [
                'label' => 'Premium Tools',
                'link' => 'premium-tools',
                'params' => '{"permission":"App\\Http\\Controllers\\Vendor\\PremiumToolsController@index", "route_name":["vendor.premium.tools"]}',
                'is_default' => 1,
                'menu' => 3,
                'icon' => '',
                'depth' => 0,
                'parent' => 0,
                'sort' => 15,
                'is_custom_menu' => 0,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'label' => 'Premium Tools',
                'link' => 'premium-tools',
                'params' => '{"permission":"App\\Http\\Controllers\\PremiumToolsController@index", "route_name":["admin.premium.tools"]}',
                'is_default' => 1,
                'menu' => 1,
                'icon' => '',
                'depth' => 0,
                'parent' => 0,
                'sort' => 68,
                'is_custom_menu' => 0,
                'created_at' => \Carbon\Carbon::now(),
            ]
        ]);
    }

    public function down()
    {
        //
    }
};
