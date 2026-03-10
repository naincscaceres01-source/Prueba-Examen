<?php

namespace Database\Factories;

use App\Models\Teacher;
use Illuminate\Database\Eloquent\Factories\Factory;

class CourseFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'            => $this->faker->randomElement([
                'Cálculo I', 'Programación', 'Física I',
                'Historia Universal', 'Inglés Técnico',
                'Base de Datos', 'Redes', 'Química General',
                'Álgebra Lineal', 'Estadística',
            ]),
            'code'            => strtoupper($this->faker->bothify('CUR-###??')),
            'description'     => $this->faker->sentence(),
            'credits'         => $this->faker->numberBetween(2, 6),
            'teacher_id'      => Teacher::factory(),
            'academic_period' => $this->faker->randomElement([
                'Primero', 'Segundo', 'Tercero', 'Cuarto', 'Quinto'
            ]),
            'capacity'        => $this->faker->numberBetween(20, 40),
            'status'          => $this->faker->randomElement(['Active', 'Inactive']),
        ];
    }
}