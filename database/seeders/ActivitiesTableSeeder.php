<?php

namespace Database\Seeders;

use App\Services\Models\Level;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ActivitiesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $now = Carbon::now();

        // Define document for each level of a plan
        $documents = [
            'neo_prep_plus' => [
                'Pre A1' => [
                    ['name' => 'RCA 0: Pre-A1 Starter', 'text_file' => 'RCA 0 neoPrep+ Pre-A1 - Starter.pdf', 'graphics_file' => '', 'lower' => 0, 'upper' => 4999],
                    ['name' => 'RCA 1: Pre-A1 Four People 1', 'text_file' => 'RCA 1 neoPrep+ Pre-A1 - Four People 1.pdf', 'graphics_file' => '', 'lower' => 5000, 'upper' => 10750],
                    ['name' => 'RCA 2: Pre-A1 Four People 2', 'text_file' => 'RCA 2 neoPrep+ Pre-A1 - Four People 2.pdf', 'graphics_file' => '', 'lower' => 10751, 'upper' => 16500],
                    ['name' => 'RCA 3: Pre-A1 Men and Women 1', 'text_file' => 'RCA 3 neoPrep+ Pre-A1 - Men and Women 1.pdf', 'graphics_file' => '', 'lower' => 16501, 'upper' => 22751],
                    ['name' => 'RCA 4: Pre-A1 Men and Women 2', 'text_file' => 'RCA 4 neoPrep+ Pre-A1 - Men and Women 2.pdf', 'graphics_file' => '', 'lower' => 22752, 'upper' => 29000],
                    ['name' => 'RCA 5: Pre-A1 Countries and Cities 1', 'text_file' => 'RCA 5 neoPrep+ Pre-A1 - Countries and Cities 1.pdf', 'graphics_file' => '', 'lower' => 29001, 'upper' => 35251],
                    ['name' => 'RCA 6: Pre-A1 Countries and Cities 2', 'text_file' => 'RCA 6 neoPrep+ Pre-A1 - Countries and Cities 2.pdf', 'graphics_file' => '', 'lower' => 35252, 'upper' => 41500],
                    ['name' => 'RCA 7: Pre-A1 Names and Ages 1', 'text_file' => 'RCA 7 neoPrep+ Pre-A1 - Names and Ages 1.pdf', 'graphics_file' => '', 'lower' => 41501, 'upper' => 47751],
                    ['name' => 'RCA 8: Pre-A1 Names and Ages 2', 'text_file' => 'RCA 8 neoPrep+ Pre-A1 - Names and Ages 2.pdf', 'graphics_file' => '', 'lower' => 47752, 'upper' => 54000],
                    ['name' => 'RCA 9: Pre-A1 Tom\'s Family 1', 'text_file' => 'RCA 9 neoPrep+ Pre-A1 - Tom\'s Family 1.pdf', 'graphics_file' => '', 'lower' => 54001, 'upper' => 60251],
                    ['name' => 'RCA 10: Pre-A1 Tom\'s Family 2', 'text_file' => 'RCA 10 neoPrep+ Pre-A1 - Tom\'s Family 2.pdf', 'graphics_file' => '', 'lower' => 60252, 'upper' => 66500],
                    ['name' => 'RCA 11: Pre-A1 Four Cities 1', 'text_file' => 'RCA 11 neoPrep+ Pre-A1 - Four Cities 1.pdf', 'graphics_file' => '', 'lower' => 66501, 'upper' => 69751],
                    ['name' => 'RCA 12: Pre-A1 Four Cities 2', 'text_file' => 'RCA 12 neoPrep+ Pre-A1 - Four Cities 2.pdf', 'graphics_file' => '', 'lower' => 69752, 'upper' => 73000],
                ], 'A1' => [
                    ['name' => 'RCA 0: A1 Starter', 'text_file' => 'RCA 0 neoPrep+ A1 - Starter.pdf', 'graphics_file' => '', 'lower' => 0, 'upper' => 5799],
                    ['name' => 'RCA 1: A1 Ana and Her Family 1', 'text_file' => 'RCA 1 neoPrep+ A1 - Ana and Her Family 1.pdf', 'graphics_file' => '', 'lower' => 5800, 'upper' => 11950],
                    ['name' => 'RCA 2: A1 Ana and Her Family 2', 'text_file' => 'RCA 2 neoPrep+ A1 - Ana and Her Family 2.pdf', 'graphics_file' => '', 'lower' => 11951, 'upper' => 18100],
                    ['name' => 'RCA 3: A1 Helen\'s Job and Family 1', 'text_file' => 'RCA 3 neoPrep+ A1 - Helen\'s Job and Family 1.pdf', 'graphics_file' => '', 'lower' => 18101, 'upper' => 24251],
                    ['name' => 'RCA 4: A1 Helen\'s Job and Family 2', 'text_file' => 'RCA 4 neoPrep+ A1 - Helen\'s Job and Family 2.pdf', 'graphics_file' => '', 'lower' => 24252, 'upper' => 30400],
                    ['name' => 'RCA 5: A1 Ana and Tony 1', 'text_file' => 'RCA 5 neoPrep+ A1 - Ana and Tony 1.pdf', 'graphics_file' => '', 'lower' => 30401, 'upper' => 36551],
                    ['name' => 'RCA 6: A1 Ana and Tony 2', 'text_file' => 'RCA 6 neoPrep+ A1 - Ana and Tony 2.pdf', 'graphics_file' => '', 'lower' => 36552, 'upper' => 42700],
                    ['name' => 'RCA 7: A1 Likes and Abilities 1', 'text_file' => 'RCA 7 neoPrep+ A1 - Likes and Abilities 1.pdf', 'graphics_file' => '', 'lower' => 42701, 'upper' => 49201],
                    ['name' => 'RCA 8: A1 Likes and Abilities 2', 'text_file' => 'RCA 8 neoPrep+ A1 - Likes and Abilities 2.pdf', 'graphics_file' => '', 'lower' => 49202, 'upper' => 55700],
                    ['name' => 'RCA 9: A1 Address and Location 1', 'text_file' => 'RCA 9 neoPrep+ A1 - Address and Location 1.pdf', 'graphics_file' => '', 'lower' => 55701, 'upper' => 62526],
                    ['name' => 'RCA 10: A1 Address and Location 2', 'text_file' => 'RCA 10 neoPrep+ A1 - Address and Location 2.pdf', 'graphics_file' => '', 'lower' => 62527, 'upper' => 69350],
                    ['name' => 'RCA 11: A1 Describing People 1', 'text_file' => 'RCA 11 neoPrep+ A1 - Describing People 1.pdf', 'graphics_file' => '', 'lower' => 69351, 'upper' => 72926],
                    ['name' => 'RCA 12: A1 Describing People 2', 'text_file' => 'RCA 12 neoPrep+ A1 - Describing People 2.pdf', 'graphics_file' => '', 'lower' => 72927, 'upper' => 76500],
                ], 'A1+' => [
                    ['name' => 'RCA 0: A1+ Starter', 'text_file' => 'RCA 0 neoPrep+ A1+ Starter.pdf', 'graphics_file' => '', 'lower' => 0, 'upper' => 8649],
                    ['name' => 'RCA 1: A1+ Math - Numbers 1', 'text_file' => 'RCA 1 neoPrep+ A1+ Math - Numbers 1.pdf', 'graphics_file' => '', 'lower' => 8650, 'upper' => 13216],
                    ['name' => 'RCA 2: A1+ Math - Numbers 2', 'text_file' => 'RCA 2 neoPrep+ A1+ Math - Numbers 2.pdf', 'graphics_file' => '', 'lower' => 13217, 'upper' => 17782],
                    ['name' => 'RCA 3: A1+ Math - Numbers 3', 'text_file' => 'RCA 3 neoPrep+ A1+ Math - Numbers 3.pdf', 'graphics_file' => '', 'lower' => 17783, 'upper' => 22349],
                    ['name' => 'RCA 4: A1+ Ratios', 'text_file' => 'RCA 4 neoPrep+ A1+ Ratios.pdf', 'graphics_file' => '', 'lower' => 22350, 'upper' => 33499],
                    ['name' => 'RCA 5: A1+ Science - Matter 1', 'text_file' => 'RCA 5 neoPrep+ A1+ Science - Matter 1.pdf', 'graphics_file' => '', 'lower' => 33500, 'upper' => 37849],
                    ['name' => 'RCA 6: A1+ Science - Matter 2', 'text_file' => 'RCA 6 neoPrep+ A1+ Science - Matter 2.pdf', 'graphics_file' => '', 'lower' => 37850, 'upper' => 42199],
                    ['name' => 'RCA 7: A1+ Science - Matter 3', 'text_file' => 'RCA 7 neoPrep+ A1+ Science - Matter 3.pdf', 'graphics_file' => '', 'lower' => 42200, 'upper' => 46549],
                    ['name' => 'RCA 8: A1+ Ice', 'text_file' => 'RCA 8 neoPrep+ A1+ Ice.pdf', 'graphics_file' => '', 'lower' => 46550, 'upper' => 57699],
                    ['name' => 'RCA 9: A1+ Geography - The Earth 1', 'text_file' => 'RCA 9 neoPrep+ A1+ Geography - The Earth 1.pdf', 'graphics_file' => '', 'lower' => 57700, 'upper' => 62082],
                    ['name' => 'RCA 10: A1+ Geography - The Earth 2', 'text_file' => 'RCA 10 neoPrep+ A1+ Geography - The Earth 2.pdf', 'graphics_file' => '', 'lower' => 62083, 'upper' => 66466],
                    ['name' => 'RCA 11: A1+ Geography - The Earth 3', 'text_file' => 'RCA 11 neoPrep+ A1+ Geography - The Earth 3.pdf', 'graphics_file' => '', 'lower' => 66467, 'upper' => 70849],
                    ['name' => 'RCA 12: A1+ Time Zones', 'text_file' => 'RCA 12 neoPrep+ A1+ Time Zones.pdf', 'graphics_file' => '', 'lower' => 70850, 'upper' => 74000],
                    // ], 'A2' => [
                    // ], 'A2+' => [
                    // ], 'B1' => [
                    // ], 'B1+' => [
                    // ], 'B2' => [
                    // ], 'B2+' => [
                    // ], 'C1' => [
                    // ], 'C1-Bridge' => [
                ],
            ], 'neop_plus' => [
                'Pre A1' => [
                    ['name' => 'RCA 0: Pre-A1 Starter', 'text_file' => 'RCA 0 neo+ Pre-A1 - Starter.pdf', 'graphics_file' => '', 'lower' => 0, 'upper' => 4999],
                    ['name' => 'RCA 1: Pre-A1 Four People 1', 'text_file' => 'RCA 1 neo+ Pre-A1 - Four People 1.pdf', 'graphics_file' => '', 'lower' => 5000, 'upper' => 10750],
                    ['name' => 'RCA 2: Pre-A1 Four People 2', 'text_file' => 'RCA 2 neo+ Pre-A1 - Four People 2.pdf', 'graphics_file' => '', 'lower' => 10751, 'upper' => 16500],
                    ['name' => 'RCA 3: Pre-A1 Men and Women 1', 'text_file' => 'RCA 3 neo+ Pre-A1 - Men and Women 1.pdf', 'graphics_file' => '', 'lower' => 16501, 'upper' => 22751],
                    ['name' => 'RCA 4: Pre-A1 Men and Women 2', 'text_file' => 'RCA 4 neo+ Pre-A1 - Men and Women 2.pdf', 'graphics_file' => '', 'lower' => 22752, 'upper' => 29000],
                    ['name' => 'RCA 5: Pre-A1 Countries and Cities 1', 'text_file' => 'RCA 5 neo+ Pre-A1 - Countries and Cities 1.pdf', 'graphics_file' => '', 'lower' => 29001, 'upper' => 35251],
                    ['name' => 'RCA 6: Pre-A1 Countries and Cities 2', 'text_file' => 'RCA 6 neo+ Pre-A1 - Countries and Cities 2.pdf', 'graphics_file' => '', 'lower' => 35252, 'upper' => 41500],
                    ['name' => 'RCA 7: Pre-A1 Names and Ages 1', 'text_file' => 'RCA 7 neo+ Pre-A1 - Names and Ages 1.pdf', 'graphics_file' => '', 'lower' => 41501, 'upper' => 47751],
                    ['name' => 'RCA 8: Pre-A1 Names and Ages 2', 'text_file' => 'RCA 8 neo+ Pre-A1 - Names and Ages 2.pdf', 'graphics_file' => '', 'lower' => 47752, 'upper' => 54000],
                    ['name' => 'RCA 9: Pre-A1 Tom\'s Family 1', 'text_file' => 'RCA 9 neo+ Pre-A1 - Tom\'s Family 1.pdf', 'graphics_file' => '', 'lower' => 54001, 'upper' => 60251],
                    ['name' => 'RCA 10: Pre-A1 Tom\'s Family 2', 'text_file' => 'RCA 10 neo+ Pre-A1 - Tom\'s Family 2.pdf', 'graphics_file' => '', 'lower' => 60252, 'upper' => 66500],
                    ['name' => 'RCA 11: Pre-A1 Four Cities 1', 'text_file' => 'RCA 11 neo+ Pre-A1 - Four Cities 1.pdf', 'graphics_file' => '', 'lower' => 66501, 'upper' => 69751],
                    ['name' => 'RCA 12: Pre-A1 Four Cities 2', 'text_file' => 'RCA 12 neo+ Pre-A1 - Four Cities 2.pdf', 'graphics_file' => '', 'lower' => 69752, 'upper' => 73000],
                ], 'A1' => [
                    ['name' => 'RCA 0: A1 Starter', 'text_file' => 'RCA 0 neo+ A1 - Starter.pdf', 'graphics_file' => '', 'lower' => 0, 'upper' => 5799],
                    ['name' => 'RCA 1: A1 Ana and Her Family 1', 'text_file' => 'RCA 1 neo+ A1 - Ana and Her Family 1.pdf', 'graphics_file' => '', 'lower' => 5800, 'upper' => 11950],
                    ['name' => 'RCA 2: A1 Ana and Her Family 2', 'text_file' => 'RCA 2 neo+ A1 - Ana and Her Family 2.pdf', 'graphics_file' => '', 'lower' => 11951, 'upper' => 18100],
                    ['name' => 'RCA 3: A1 Helen\'s Job and Family 1', 'text_file' => 'RCA 3 neo+ A1 - Helen\'s Job and Family 1.pdf', 'graphics_file' => '', 'lower' => 18101, 'upper' => 24251],
                    ['name' => 'RCA 4: A1 Helen\'s Job and Family 2', 'text_file' => 'RCA 4 neo+ A1 - Helen\'s Job and Family 2.pdf', 'graphics_file' => '', 'lower' => 24252, 'upper' => 30400],
                    ['name' => 'RCA 5: A1 Ana and Tony 1', 'text_file' => 'RCA 5 neo+ A1 - Ana and Tony 1.pdf', 'graphics_file' => '', 'lower' => 30401, 'upper' => 36551],
                    ['name' => 'RCA 6: A1 Ana and Tony 2', 'text_file' => 'RCA 6 neo+ A1 - Ana and Tony 2.pdf', 'graphics_file' => '', 'lower' => 36552, 'upper' => 42700],
                    ['name' => 'RCA 7: A1 Likes and Abilities 1', 'text_file' => 'RCA 7 neo+ A1 - Likes and Abilities 1.pdf', 'graphics_file' => '', 'lower' => 42701, 'upper' => 49201],
                    ['name' => 'RCA 8: A1 Likes and Abilities 2', 'text_file' => 'RCA 8 neo+ A1 - Likes and Abilities 2.pdf', 'graphics_file' => '', 'lower' => 49202, 'upper' => 55700],
                    ['name' => 'RCA 9: A1 Address and Location 1', 'text_file' => 'RCA 9 neo+ A1 - Address and Location 1.pdf', 'graphics_file' => '', 'lower' => 55701, 'upper' => 62526],
                    ['name' => 'RCA 10: A1 Address and Location 2', 'text_file' => 'RCA 10 neo+ A1 - Address and Location 2.pdf', 'graphics_file' => '', 'lower' => 62527, 'upper' => 69350],
                    ['name' => 'RCA 11: A1 Describing People 1', 'text_file' => 'RCA 11 neo+ A1 - Describing People 1.pdf', 'graphics_file' => '', 'lower' => 69351, 'upper' => 72926],
                    ['name' => 'RCA 12: A1 Describing People 2', 'text_file' => 'RCA 12 neo+ A1 - Describing People 2.pdf', 'graphics_file' => '', 'lower' => 72927, 'upper' => 76500],
                ], 'A1+' => [
                    ['name' => 'RCA 0: A1+ Starter', 'text_file' => 'RCA 0 neo+ A1+ Starter.pdf', 'graphics_file' => 'RCA 0 neo+ A1+ Starter Graphics.pdf', 'lower' => 0, 'upper' => 8649],
                    ['name' => 'RCA 1: A1+ Names and Places 1', 'text_file' => 'RCA 1 neo+ A1+ Names and Places 1.pdf', 'graphics_file' => 'RCA 1 neo+ A1+ Names and Places 1 Graphics.pdf', 'lower' => 8650, 'upper' => 13216],
                    ['name' => 'RCA 2: A1+ Names and Places 2', 'text_file' => 'RCA 2 neo+ A1+ Names and Places 2.pdf', 'graphics_file' => 'RCA 2 neo+ A1+ Names and Places 2 Graphics.pdf', 'lower' => 13217, 'upper' => 17782],
                    ['name' => 'RCA 3: A1+ Jobs and Family 1', 'text_file' => 'RCA 3 neo+ A1+ Jobs and Family 1.pdf', 'graphics_file' => 'RCA 3 neo+ A1+ Jobs and Family 1 Graphics.pdf', 'lower' => 17783, 'upper' => 22349],
                    ['name' => 'RCA 4: A1+ Jobs and Family 2', 'text_file' => 'RCA 4 neo+ A1+ Jobs and Family 2.pdf', 'graphics_file' => 'RCA 4 neo+ A1+ Jobs and Family 2 Graphics.pdf', 'lower' => 22350, 'upper' => 33499],
                    ['name' => 'RCA 5: A1+ Video Interactions 1', 'text_file' => 'RCA 5 neo+ A1+ Video Interactions 1.pdf', 'graphics_file' => 'RCA 5 neo+ A1+ Video Interactions 1 Graphics.pdf', 'lower' => 33500, 'upper' => 37849],
                    ['name' => 'RCA 6: A1+ Family Schedule 1', 'text_file' => 'RCA 6 neo+ A1+ Family Schedule 1.pdf', 'graphics_file' => 'RCA 6 neo+ A1+ Family Schedule 1 Graphics.pdf', 'lower' => 37850, 'upper' => 42199],
                    ['name' => 'RCA 7: A1+ Family Schedule 2', 'text_file' => 'RCA 7 neo+ A1+ Family Schedule 2.pdf', 'graphics_file' => 'RCA 7 neo+ A1+ Family Schedule 2 Graphics.pdf', 'lower' => 42200, 'upper' => 46549],
                    ['name' => 'RCA 8: A1+ Matrix Vocabulary 1', 'text_file' => 'RCA 8 neo+ A1+ Matrix Vocabulary 1.pdf', 'graphics_file' => 'RCA 8 neo+ A1+ Matrix Vocabulary 1 Graphics.pdf', 'lower' => 46550, 'upper' => 57699],
                    ['name' => 'RCA 9: A1+ Matrix Vocabulary 2', 'text_file' => 'RCA 9 neo+ A1+ Matrix Vocabulary 2.pdf', 'graphics_file' => 'RCA 9 neo+ A1+ Matrix Vocabulary 2 Graphics.pdf', 'lower' => 57700, 'upper' => 62082],
                    ['name' => 'RCA 10: A1+ Likes and Dislikes 1', 'text_file' => 'RCA 10 neo+ A1+ Likes and Dislikes 1.pdf', 'graphics_file' => 'RCA 10 neo+ A1+ Likes and Dislikes 1 Graphics.pdf', 'lower' => 62083, 'upper' => 66466],
                    ['name' => 'RCA 11: A1+ Likes and Dislikes 2', 'text_file' => 'RCA 11 neo+ A1+ Likes and Dislikes 2.pdf', 'graphics_file' => 'RCA 11 neo+ A1+ Likes and Dislikes 2 Graphics.pdf', 'lower' => 66467, 'upper' => 70849],
                    ['name' => 'RCA 12: A1+ Video Interactions 2', 'text_file' => 'RCA 12 neo+ A1+ Video Interactions 2.pdf', 'graphics_file' => 'RCA 12 neo+ A1+ Video Interactions 2 Graphics.pdf', 'lower' => 70850, 'upper' => 74000],
                    // ], 'A2' => [
                    // ], 'A2+' => [
                    // ], 'B1' => [
                    // ], 'B1+' => [
                    // ], 'B2' => [
                    // ], 'B2+' => [
                    // ], 'C1' => [
                    // ], 'C1-Bridge' => [
                ],
            ],
            'pro' => [
                // 'A1' => [
                // ], 'A2' => [
                // ], 'B1' => [
                // ], 'B2' => [
                // ], 'C1' => [
                // ]
            ],
        ];

        // Loop through all the plans
        foreach ($documents as $planKey => $planLevels) {
            foreach ($planLevels as $levelKey => $targetLessons) {
                foreach ($targetLessons as $targetLesson) {
                    DB::table('activities')->insert([
                        'plan' => $planKey,
                        'level' => $levelKey,
                        'name' => $targetLesson['name'] ?: '',
                        'text_file' => $targetLesson['text_file'] ? sprintf('%s/%s/%s/%s', 'storage/RCA', $planKey, Level::getFolderName($levelKey), $targetLesson['text_file']) : null,
                        'graphics_file' => $targetLesson['graphics_file'] ? sprintf('%s/%s/%s/%s', 'storage/RCA', $planKey, Level::getFolderName($levelKey), $targetLesson['graphics_file']) : null,
                        'lower_range' => $targetLesson['lower'] ?: 0,
                        'upper_range' => $targetLesson['upper'] ?: 0,
                        'created_at' => $now,
                        'updated_at' => $now,
                    ]);
                }
            }
        }
    }
}
