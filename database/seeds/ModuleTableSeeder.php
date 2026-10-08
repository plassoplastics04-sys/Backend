<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ModuleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('modules')->insert([
            [
                'id'        =>  1,
                'name'      =>  'dashboard',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  2,
                'name'      =>  'user_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  3,
                'name'      =>  'order_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  4,
                'name'      =>  'account_request',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  5,
                'name'      =>  'product_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  6,
                'name'      =>  'payment_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  7,
                'name'      =>  'banner_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  8,
                'name'      =>  'master_Data',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  9,
                'name'      =>  'advertisement_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  10,
                'name'      =>  'query',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  11,
                'name'      =>  'inbox',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  12,
                'name'      =>  'CMS',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  13,
                'name'      =>  'FAQ',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  14,
                'name'      =>  'rating_&_Review',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  15,
                'name'      =>  'credit_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  16,
                'name'      =>  'subadmin_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  17,
                'name'      =>  'role_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  18,
                'name'      =>  'help_&_support',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  19,
                'name'      =>  'notification_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],           
            [
                'id'        =>  20,
                'name'      =>  'call_support_section',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  21,
                'name'      =>  'badge_management',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  22,
                'name'      =>  'admin_notice',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ]

        ]);
    }
}
