<?php

namespace Database\Factories;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
   public function definition()
{
    return [
        'firstName' => $this->faker->firstName(),
        'lastName' => $this->faker->lastName(),
        'email' => $this->faker->unique()->safeEmail(),
        'password' => Hash::make('password'), // default password
    ];
}
}
