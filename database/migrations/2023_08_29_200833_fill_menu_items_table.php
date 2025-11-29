<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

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
                'label' => 'Plans',
                'link' => 'Plan/All',
                'params' => '{"permission":"App\\Http\\Controllers\\PlanController@index","route_name":["plan-all"]}',
                'is_default' => 1,
                'menu' => 1,
                'depth' => 1,
                'parent' => 57,
                'sort' => 44,
                'is_custom_menu' => 1,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'label' => 'FAQ',
                'link' => 'FAQ/All',
                'params' => '{"permission":"App\\Http\\Controllers\\FaqController@index","route_name":["faq-list"]}',
                'is_default' => 1,
                'menu' => 1,
                'depth' => 1,
                'parent' => 57,
                'sort' => 45,
                'is_custom_menu' => 1,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'label' => 'Topics',
                'link' =>'Topics/All',
                'params' => '{"permission":"App\\Http\\Controllers\\FaqController@index","route_name":["topics_list"]}',
                'is_default' => 1,
                'menu' => 1,
                'depth' => 1,
                'parent' => 57,
                'sort' => 46,
                'is_custom_menu' => 1,
                'created_at' => \Carbon\Carbon::now(),
            ],

            [
                'label' => 'Personnel',
                'link' =>'users/all',
                'params' => '{"permission":"App\\Http\\Controllers\\Vendor\\VendorPersonnelController@index","route_name":["vendor.user.list"]}',
                'is_default' => 1,
                'menu' => 3,
                'depth' => 1,
                'parent' => 147,
                'sort' => 9,
                'is_custom_menu' => 1,
                'created_at' => \Carbon\Carbon::now(),
            ],

        ]);
    }

    public function down()
    {
        DB::table('menu_items')->truncate();
    }
};
