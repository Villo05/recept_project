<?php

namespace Database\Seeders;

use App\Models\Recept;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ReceptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $receptek = [
            [
                'id' => 1,
                'nev' => 'Lecsó',
                'kat_id' => 1,
                'kep_eleresi_ut' =>
                'kepek/lecso.jpg',
                'leiras' => 'Hagymán dinsztelt paprika és paradicsom pirospaprikával, lassan összefőzve. Kolbásszal vagy tojással még laktatóbb, friss kenyérrel az igazi.'
            ],
            [
                'id' => 2,
                'nev' => 'Rakott krumpli',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'kepek/rakottkrumpli.jpg',
                'leiras' => 'Főtt burgonya, tojás és kolbász rétegezve, bőven tejföllel. A sütőben pirosra sütve kerül az asztalra.'
            ],
            [
                'id' => 3,
                'nev' => 'Marhapörkölt',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'kepek/porkolt.jpg',
                'leiras' => 'Sok hagymával és pirospaprikával, lassú tűzön puhára főzött marhahús. Galuskával vagy főtt burgonyával kínálják.'
            ],
            [
                'id' => 4,
                'nev' => 'Paradicsomleves',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/paradicsomleves.jpg',
                'leiras' => 'Édeskés, selymes leves érett paradicsomból, betűtésztával. Egy kevés zellerlevél teszi igazán illatossá.'
            ],
            [
                'id' => 5,
                'nev' => 'Gyümölcsleves',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/gyumolcsleves.jpg',
                'leiras' => 'Meggyből főzött, fahéjas és szegfűszeges hideg leves. Tejszínnel sűrítve nyáron különösen frissítő.'
            ],
            [
                'id' => 6,
                'nev' => 'Zöldborsóleves',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/borsoleves.jpg',
                'leiras' => 'Zsenge zöldborsóból és sárgarépából készült könnyű leves, apró galuskával és friss petrezselyemmel.'
            ],
            [
                'id' => 7,
                'nev' => 'Mákos guba',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/makosguba.jpg',
                'leiras' => 'Tejjel leforrázott kifli cukros darált mákkal összeforgatva. Vaníliasodóval tálalva a legfinomabb.'
            ],
            [
                'id' => 8,
                'nev' => 'Almás pite',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/almaspite.jpg',
                'leiras' => 'Omlós tészta között fahéjas, reszelt almás töltelék. Porcukorral megszórva, langyosan a legjobb.'
            ],
            [
                'id' => 9,
                'nev' => 'Rizsfelfújt',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/rizsfelfujt.jpg',
                'leiras' => 'Tejben főtt rizsből, tojással és mazsolával sütött édesség. Baracklekvárral kínálják.'
            ],
            [
                'id' => 10,
                'nev' => 'Uborkasaláta',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'kepek/uborkasalata.jpg',
                'leiras' => 'Vékonyra szelt uborka fokhagymás, ecetes lében. A tetejére tejföl és egy kevés pirospaprika kerül.'
            ],
            [
                'id' => 11,
                'nev' => 'Görög saláta',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'kepek/gorogsalata.jpg',
                'leiras' => 'Paradicsom, uborka, lilahagyma, olívabogyó és feta sajt, olívaolajjal és oregánóval meglocsolva.'
            ],
            [
                'id' => 12,
                'nev' => 'Cézár saláta',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'kepek/cezarsalata.jpg',
                'leiras' => 'Ropogós római saláta grillezett csirkével, pirított kenyérkockával, parmezánnal és krémes öntettel.'
            ],
        ];

        foreach ($receptek as $recept) {
            Recept::updateOrCreate(
                ['id' => $recept['id']],
                [
                    'nev' => $recept['nev'],
                    'kat_id' => $recept['kat_id'],
                    'kep_eleresi_ut' => $recept['kep_eleresi_ut'],
                    'leiras' => $recept['leiras'],
                ]
            );
        }
    }
}
