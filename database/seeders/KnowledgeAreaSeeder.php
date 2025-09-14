<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KnowledgeArea;

class KnowledgeAreaSeeder extends Seeder
{
    public function run(): void
    {
        KnowledgeArea::factory()->count(10)->create();
    }
}
