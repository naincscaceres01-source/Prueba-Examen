<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class FacultyFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement([
                'Ingeniería',
                'Medicina',
                'Derecho',
                'Arquitectura',
                'Administración',
                'Ciencias',
                'Educación',
                'Economía',
                'Psicología',
                'Enfermería',
            ]),
            'dean' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
        ];
    }
}