<?php

namespace Database\Factories;

use App\Models\KnowledgeArea;
use Illuminate\Database\Eloquent\Factories\Factory;

class KnowledgeAreaFactory extends Factory
{
    protected $model = KnowledgeArea::class;

    public function definition(): array
    {
        return [
            'area_name' => $this->faker->word,
        ];
    }
}
