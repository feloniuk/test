<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CreateFaqInMenu extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        
        if (\DB::table('menu_items')->where('label', 'FAQ')->doesntExist()) {

            $id_menu = \DB::table('menu_items')->insertGetId([
                'label' => 'FAQ',
                'link' => 'FAQ',
                'is_default' => 1,
                'parent' => 0,
                'menu' => 1,
                'depth' => 0,
                'is_custom_menu' => 1,
                'icon' => 'fas fa-question',
            ]);

            \DB::table('menu_items')->insert([
                [
                    'label' => 'All FAQ',
                    'link' => 'FAQ/All',
                    'is_default' => 1,
                    'parent' => $id_menu,
                    'menu' => 1,
                    'depth' => 1,
                    'is_custom_menu' => 1,
                ],
                [
                    'label' => 'Add FAQ', 
                    'link' => 'FAQ/Add',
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
