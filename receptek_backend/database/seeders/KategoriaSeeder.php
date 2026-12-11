<?php

namespace Database\Seeders;

use App\Models\Kategoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kategoriak = [
            ['id' => 1, 'nev' => 'főétel'],
            ['id' => 2, 'nev' => 'leves'],
            ['id' => 3, 'nev' => 'édesség'],
            ['id' => 4, 'nev' => 'saláta'],
        ];

        foreach ($kategoriak as $kategoria) {
            Kategoria::updateOrCreate(
                ['id' => $kategoria['id']],
                ['nev' => $kategoria['nev']]
            );
        }
    }
}
