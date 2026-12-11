<?php

namespace Database\Factories;

use App\Models\Kategoria;
use App\Models\Recept;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recept>
 */
class ReceptFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $etelek = [
            'Gulyásleves', 'Rántott hús', 'Bolognai spagetti', 
            'Gyros tál', 'Margherita pizza', 'Palacsinta', 
            'Cézár saláta', 'Sajtos-tejfölös lángos', 'Carbonara'
        ];
        
        return [
            'nev' => fake()->randomElement($etelek),
            'kat_id' => Kategoria::inRandomOrder()->first()?->id ?? Kategoria::factory(),
            'kep_eleresi_ut' => 'kepek/' . fake()->numberBetween(1, 20) . '.jpg',
            'leiras' =>fake()->sentence(2),
        ];
    }
}
