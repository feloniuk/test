<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreatePlanInMenu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        if (\DB::table('menu_items')->where('label', 'Plans')->doesntExist()) {

            $id_menu = \DB::table('menu_items')->insertGetId([
                'label' => 'Plans',
                'link' => 'plan',
                'is_default' => 1,
                'parent' => 0,
                'menu' => 1,
                'depth' => 0,
                'is_custom_menu' => 1,
                'icon' => 'fas fa-receipt',
            ]);

            \DB::table('menu_items')->insert([
                [
                    'label' => 'All Plans',
                    'link' => 'Plan/All',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 1,
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
                [
                    'label' => 'Add Plan', 
                    'link' => 'Plans/Add',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 1, 
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
            ]);

        }
    }
}
