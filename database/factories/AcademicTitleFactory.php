<?php

namespace Database\Factories;

use App\Models\AcademicTitle;
use Illuminate\Database\Eloquent\Factories\Factory;

class AcademicTitleFactory extends Factory
{
    protected $model = AcademicTitle::class;

    public function definition(): array
    {
        return [
            'title_name' => $this->faker->jobTitle,
        ];
    }
}
