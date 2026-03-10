<?php

namespace Database\Factories;

use App\Models\Faculty;
use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'           => $this->faker->name(),
            'email'          => $this->faker->unique()->safeEmail(),
            'phone'          => $this->faker->phoneNumber(),
            'address'        => $this->faker->address(),
            'status'         => $this->faker->randomElement(['Active', 'Inactive', 'Finished']),
            'acc_number'     => strtoupper($this->faker->bothify('ACC-####??')),
            'admission_type' => $this->faker->randomElement(['Exam', 'Transfer', 'Scholarship', 'Other']),
            'faculty_id'     => Faculty::factory(),
        ];
    }
}