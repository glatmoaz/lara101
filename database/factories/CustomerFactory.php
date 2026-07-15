<?php

namespace Database\Factories;


use App\Models\Customer;
use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<\App\Models\Customer>
 */
class CustomerFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'gender_id' => Gender::query()
                ->inRandomOrder()
                ->value('id'),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->phoneNumber(),

        ];
    }
}

