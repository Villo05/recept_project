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
                'nev' => 'Klasszikus gulyásleves',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'kepek/gulyasleves.jpg',
                'leiras' => 'A hagyományos magyar konyha egyik legismertebb, gazdagon fűszerezett egytálétele. Marhahúsból, burgonyából, sárgarépából és csipetkével készül, pirospaprikás alaplében. Friss fehér kenyérrel tálalva a legfinomabb.'
            ],
            [
                'id' => 2,
                'nev' => 'Csirkepaprikás nokedlivel',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/csirkepaprikas.jpg',
                'leiras' => 'Omlós csirkecombok selymes, tejfölös-pirospaprikás szaftban megfőzve. A mellé tálalt frissen szaggatott nokedli tökéletesen felszívja a fűszeres mártást. Uborkasalátával kínálva igazi vasárnapi klasszikus.'
            ],
            [
                'id' => 3,
                'nev' => 'Somlói galuska',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/somloi.jpg',
                'leiras' => 'Háromféle piskótából álló, rumos-mazsolás cukorsziruppal meglocsolt magyar desszert. Vaníliakrémmel, dióval és gazdag csokoládéöntettel rétegezik. Tálalás előtt bőséges adag tejszínhabbal díszítik.'
            ],
            [
                'id' => 4,
                'nev' => 'Húsleves gazdagon',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'kepek/husleves.jpg',
                'leiras' => 'Lassú tűzön, órákon át gyöngyözve főtt aranysárga erőleves. Tele van omlós tyúkhússal, sárgarépával, fehérrépával és zellerrel. Finom cérnametélttel tálalva minden családi ebéd elengedhetetlen nyitánya.'
            ],
            [
                'id' => 5,
                'nev' => 'Brassói aprópecsenye',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/brassoi.jpg',
                'leiras' => 'Fokhagymás, majoránnás sertésszűz kockák ropogósra sült burgonyával összeforgatva. A pirított füstölt szalonna adja meg az étel karakteres, füstös alapízét. Savanyúsággal vagy csemegeuborkával érdemes fogyasztani.'
            ],
            [
                'id' => 6,
                'nev' => 'Hortobágyi húsos palacsinta',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'kepek/hortobagyi.jpg',
                'leiras' => 'Fűszeres csirkepörkölttel töltött, batyuba hajtogatott sós palacsinták. A töltelék szaftjából készült tejfölös paprikás mártással leöntve sütik össze. Előételként és könnyebb főételként is megállja a helyét.'
            ],
            [
                'id' => 7,
                'nev' => 'Túrógombóc',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/turogomboc.jpg',
                'leiras' => 'Könnyű, lágy tehéntúróból és búzadarából formázott főtt édesség. Forró, vajon pirított édes zsemlemorzsába forgatják meg. Porcukorral megszórva és hideg tejföllel meglocsolva tálalják.'
            ],
            [
                'id' => 8,
                'nev' => 'Töltött káposzta',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/toltottkaposzta.jpg',
                'leiras' => 'Savanyú káposztalevélbe göngyölt fűszeres, rizses darált sertéshús. Füstölt oldalassal és aprókáposztával együtt főzik puhára, hogy az ízek jól összeérjenek. Friss kenyérrel és egy kanál tejföllel az igazi.'
            ],
            [
                'id' => 9,
                'nev' => 'Jókai bableves',
                'kat_id' => 1,
                'kep_eleresi_ut' => 'kepek/jokaibableves.jpg',
                'leiras' => 'Tartalmas, füstölt csülökkel és kolbásszal főtt tarkabableves. A zöldségek és a csipetke mellett a babérlevél és a fokhagyma adja meg jellegzetes zamatát. Tejfölös habarással sűrítik, ami krémessé teszi a levét.'
            ],
            [
                'id' => 10,
                'nev' => 'Bécsi szelet krumplisalátával',
                'kat_id' => 2,
                'kep_eleresi_ut' => 'kepek/becsiszelet.jpg',
                'leiras' => 'Klopfolt, aranybarnára és ropogósra sütött panírozott borjú- vagy sertésszelet. Mellé hagymás, enyhén ecetes-mustáros páclében érlelt burgonyasaláta jár. Egy szelet friss citrommal meglocsolva még üdébb az íze.'
            ],
            [
                'id' => 11,
                'nev' => 'Aranygaluska vaníliasodóval',
                'kat_id' => 3,
                'kep_eleresi_ut' => 'kepek/aranygaluska.jpg',
                'leiras' => 'Olvasztott vajba és cukros darált dióba forgatott, összeálló kelt tésztagombócok. Sütés után kívül enyhén karamellizált, belül pedig pihe-puha marad. Meleg, sűrű házi vaníliasodóval leöntve kínálják.'
            ],
            [
                'id' => 12,
                'nev' => 'Körözött pirítóssal',
                'kat_id' => 4,
                'kep_eleresi_ut' => 'kepek/korozott.jpg',
                'leiras' => 'Tehéntúróból, juhtúróból, tejfölből és vajból kikevert krémes szendvicskrém. Apróra vágott lilahagyma, őrölt kömény és édesnemes pirospaprika fűszerezi. Meleg pirítóssal és friss zöldségekkel remek reggeli vagy előétel.'
            ]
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
