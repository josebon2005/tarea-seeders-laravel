<?php

namespace Database\Factories;

use App\Models\Catedratico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Curso>
 */
class CursoFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'catedratico_id' => Catedratico::factory(),
            'codigo' => $this->faker->unique()->bothify('CUR-####-??'),
            'nombre' => $this->faker->randomElement([
                'Programacion',
                'Estructuras de Datos',
                'Bases de Datos',
                'Calculo',
                'Estadistica',
                'Redes de Computadoras',
                'Analisis de Sistemas',
                'Ingenieria de Software',
            ]).' '.$this->faker->randomElement(['I', 'II', 'III', 'Aplicada', 'Avanzada']),
            'descripcion' => $this->faker->sentence(14),
            'creditos' => $this->faker->numberBetween(2, 5),
            'cupo' => $this->faker->numberBetween(20, 45),
            'horario' => $this->faker->randomElement([
                'Lunes y Miercoles 07:00-08:30',
                'Lunes y Miercoles 18:00-19:30',
                'Martes y Jueves 09:00-10:30',
                'Martes y Jueves 17:30-19:00',
                'Sabado 08:00-11:00',
            ]),
        ];
    }
}
