<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\ScoreSeeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            GradeSeeder::class,
            StudentSeeder::class,
            SubjectSeeder::class,
            TeacherSeeder::class,
            ScoreSeeder::class,
        ]);
    }
}