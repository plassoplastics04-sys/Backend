<?php

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AccessTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        DB::table('accesses')->insert([
            [
                'id'        =>  1,
                'name'      =>  'View',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  2,
                'name'      =>  'Create',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  3,
                'name'      =>  'Edit',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ],
            [
                'id'        =>  4,
                'name'      =>  'Delete',
                'created_at'=>  Carbon::now()->toDateTimeString(),
                'updated_at'=>  Carbon::now()->toDateTimeString(),
            ]
        ]);
    }
}
