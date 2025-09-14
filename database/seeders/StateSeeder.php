<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\State;
use App\Models\Country;

class StateSeeder extends Seeder
{
    public function run(): void
    {
        State::factory()
            ->count(10)
            ->create(); // Usa Country::factory() desde StateFactory
    }
}
