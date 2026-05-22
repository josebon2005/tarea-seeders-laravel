<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Catedratico>
 */
class CatedraticoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $nombres = $this->faker->firstName().' '.$this->faker->firstName();
        $apellidos = $this->faker->lastName().' '.$this->faker->lastName();
        $usuario = Str::slug($nombres.'.'.$apellidos, '.');

        return [
            'nombres' => $nombres,
            'apellidos' => $apellidos,
            'email' => $usuario.'.'.$this->faker->unique()->numberBetween(1000, 999999).'@universidad.edu.gt',
            'telefono' => '+502 '.$this->faker->numerify('#### ####'),
            'especialidad' => $this->faker->randomElement([
                'Programacion',
                'Bases de datos',
                'Redes',
                'Matematica',
                'Fisica',
                'Administracion',
            ]),
            'fecha_contratacion' => $this->faker->dateTimeBetween('-20 years', '-1 month'),
        ];
    }
}
