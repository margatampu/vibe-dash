<?php

namespace Database\Seeders;

use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class OrganisationsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        DB::table('organisations')->insert([
            'uic' => '001',
            'name' => 'DynEd International',
            'description' => 'DynEd International',
            'left_node' => 1,
            'right_node' => 2,
            'created_at' => $now,
            'updated_at' => $now,
        ]);
    }
}
