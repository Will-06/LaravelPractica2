<?php

namespace Database\Factories;

use App\Models\Graduate;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\City;

class GraduateFactory extends Factory
{
    protected $model = Graduate::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->name,
            'birth_date' => $this->faker->date(),
            'phone' => $this->faker->phoneNumber,
            'address' => $this->faker->address,
            'email' => $this->faker->unique()->safeEmail,
            'linkedin_name' => $this->faker->userName,
            'facebook_name' => $this->faker->userName,
            'facebook_link' => $this->faker->url,
            'twitter' => $this->faker->userName,
            'undergraduate_graduation_year' => $this->faker->year,
            'graduation_modality' => $this->faker->sentence,
            'city_id' => City::factory(),
        ];
    }
}
