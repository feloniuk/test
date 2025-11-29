<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LayoutsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('layouts')->insert([
            'layout_type_id' => 1,
            'name' => 'Slider with side-boxes',
            'description' => 'Slider with side-boxes',
            'file' => 'slider-with-sideboxes-block-template-v1',
            'image' => 'custom-block-template-v1.png'
        ]);
    }
}
