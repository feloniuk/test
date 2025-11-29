<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class FillPlansTable extends Migration
{
    public function up()
    {
        DB::table('plans')->insert([
            [
                'name' => 'Individual',
                'cost' => 0.00,
                'team_size' => 2,
                'stock_limit' => 5,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'name' => 'Business',
                'cost' => 39.00,
                'team_size' => 5,
                'stock_limit' => 10,
                'created_at' => \Carbon\Carbon::now(),
            ],
            [
                'name' => 'Professional',
                'cost' => 99.00,
                'team_size' => 20,
                'stock_limit' => 40,
                'created_at' => \Carbon\Carbon::now(),
            ],
        ]);
    }

    public function down()
    {
        DB::table('plans')->truncate();
    }
}

