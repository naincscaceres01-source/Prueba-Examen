<?php

namespace Database\Factories;

use App\Models\Student;
use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;

class EnrollmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'student_id'      => Student::factory(),
            'course_id'       => Course::factory(),
            'status'          => $this->faker->randomElement(['Active', 'Inactive', 'Completed']),
            'enrollment_date' => $this->faker->dateTimeBetween('-1 year', 'now')->format('Y-m-d'),
            'grade'           => $this->faker->optional()->randomFloat(2, 0, 100),
        ];
    }
}