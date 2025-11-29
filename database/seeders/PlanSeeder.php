<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vendor;
use Carbon\Carbon;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {

        $planID = 1;
        if(Schema::hasTable('plans')){

            DB::table('plans')->insert([
                'id' => $planID,
                'name' => 'Admin plan',
                'cost' => 0.00,
                'team_size' => 1000000,
                'stock_limit' => 1000000,
                'created_at' => Carbon::now(),
                'updated_at' => null,
        ]);
        }

        $superAdmin = User::where('id', 1)->get();
        $superAdminVendor = Vendor::where('id', 1)->get();
        if(!is_null($superAdmin)){
            if(Schema::hasTable('user_plan')){
                DB::table('user_plan')->insert([
                    'id' => 1,
                    'user_id' => 1,
                    'created_at' => Carbon::now(),
                    'updated_at' => null,
                    'plan_id' => $planID,
                ]);

            }
        }
        if(!is_null($superAdminVendor)){
            if(Schema::hasTable('vendors')){
                DB::table('vendors')->update([
                    'plan_id' => $planID,
                ]);

            }
        }

    }
}
