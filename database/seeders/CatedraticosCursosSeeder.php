<?php

namespace Database\Seeders;

use App\Models\Catedratico;
use App\Models\Curso;
use Illuminate\Database\Seeder;

class CatedraticosCursosSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Catedratico::factory()
            ->count(250)
            ->create()
            ->each(function (Catedratico $catedratico): void {
                Curso::factory()
                    ->count(6)
                    ->for($catedratico)
                    ->create();
            });
    }
}
