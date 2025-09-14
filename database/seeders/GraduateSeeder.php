<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Graduate;
use App\Models\Company;
use App\Models\AcademicTitle;
use App\Models\KnowledgeArea;
class GraduateSeeder extends Seeder
{
    public function run(): void
    {
        Graduate::factory()
            ->count(20)
            ->create()
            ->each(function ($graduate) {
                // Relaciona con compañías (pivot)
                $graduate->companies()->attach(
                    Company::inRandomOrder()->take(2)->pluck('id'),
                    ['is_current' => fake()->boolean(), 'company_area' => fake()->word()]
                );
    
                // Relaciona con títulos
                $graduate->academicTitles()->attach(
                    AcademicTitle::inRandomOrder()->take(2)->pluck('id')
                );
    
                // Relaciona con áreas de conocimiento
                $graduate->knowledgeAreas()->attach(
                    KnowledgeArea::inRandomOrder()->take(2)->pluck('id')
                );
            });
    }
}
