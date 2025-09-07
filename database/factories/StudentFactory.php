<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class StudentFactory extends Factory
{
    public function definition(): array
    {
        $courses = ['BSIT', 'BAEL', 'BASS', 'BSMATH', 'BAP'];
        $years   = ['1st Year', '2nd Year', '3rd Year', '4th Year'];

        return [
            'name'   => $this->faker->name(),
            'email'  => $this->faker->unique()->safeEmail(),
            'age'    => $this->faker->numberBetween(17, 25),
            'course' => $this->faker->randomElement($courses),
            'year'   => $this->faker->randomElement($years),
        ];
    }
}
