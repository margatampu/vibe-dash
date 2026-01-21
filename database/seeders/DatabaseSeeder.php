<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Organisation;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run organisations table seeder if there is no data exist yet
        if (! Organisation::count()) {
            $this->call(OrganisationsTableSeeder::class);
        }

        // Run target lessons table seeder if there is no data exist yet
        if (! Activity::count()) {
            $this->call(ActivitiesTableSeeder::class);
        }
    }
}
