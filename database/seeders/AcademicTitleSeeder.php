<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AcademicTitle;

class AcademicTitleSeeder extends Seeder
{
    public function run(): void
    {
        AcademicTitle::factory()->count(10)->create();
    }
}
