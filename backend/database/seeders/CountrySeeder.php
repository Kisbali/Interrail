<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('countries')->insert([
            ['id' => 1, 'name' => 'Global', 'description' => 'Globális Interrail bérlet: Európa 33 országában érvényes, az utas tartózkodási helyének kivételével.', 'image_path' => 'global.jpg', 'flag_path' => 'global.png', 'is_global' => true],
            ['id' => 2, 'name' => 'Nagy-Britannia', 'description' => 'Egyországos bérlet Nagy-Britannia vasúti hálózatához. Európai lakosok számára érhető el.', 'image_path' => 'uk.jpg', 'flag_path' => 'uk.png', 'is_global' => false],
            ['id' => 3, 'name' => 'Skandinávia', 'description' => 'Skandináv térségre szóló bérlet. A forrásfájl külön régióként sorolja fel.', 'image_path' => 'scand.jpg', 'flag_path' => 'scand.png', 'is_global' => false],
            ['id' => 4, 'name' => 'Norvégia', 'description' => 'Egyországos bérlet Norvégia vasúti hálózatához.', 'image_path' => 'norway.jpg', 'flag_path' => 'norway.png', 'is_global' => false],
            ['id' => 5, 'name' => 'Spanyolország', 'description' => 'Egyországos bérlet Spanyolország vasúti hálózatához.', 'image_path' => 'spain.jpg', 'flag_path' => 'spain.png', 'is_global' => false],
            ['id' => 6, 'name' => 'Svédország', 'description' => 'Egyországos bérlet Svédország vasúti hálózatához.', 'image_path' => 'sweden.jpg', 'flag_path' => 'sweden.png', 'is_global' => false],
            ['id' => 7, 'name' => 'Svájc', 'description' => 'Egyországos bérlet Svájc vasúti hálózatához. Európai lakosok számára érhető el.', 'image_path' => 'swiss.jpg', 'flag_path' => 'swiss.png', 'is_global' => false],
            ['id' => 8, 'name' => 'Ausztria', 'description' => 'Egyországos bérlet Ausztria vasúti hálózatához.', 'image_path' => 'austri.jpg', 'flag_path' => 'austri.png', 'is_global' => false],
            ['id' => 9, 'name' => 'Franciaország', 'description' => 'Egyországos bérlet Franciaország vasúti hálózatához.', 'image_path' => 'france.jpg', 'flag_path' => 'france.png', 'is_global' => false],
            ['id' => 10, 'name' => 'Olaszország', 'description' => 'Egyországos bérlet Olaszország vasúti hálózatához.', 'image_path' => 'italy.jpg', 'flag_path' => 'italy.png', 'is_global' => false],
            ['id' => 11, 'name' => 'Benelux', 'description' => 'Belgiumot, Hollandiát és Luxemburgot magában foglaló régió.', 'image_path' => 'bnlx.jpg', 'flag_path' => 'bnlx.png', 'is_global' => false],
            ['id' => 12, 'name' => 'Dánia', 'description' => 'Egyországos bérlet Dánia vasúti hálózatához.', 'image_path' => 'denmar.jpg', 'flag_path' => 'denmar.png', 'is_global' => false],
            ['id' => 13, 'name' => 'Finnország', 'description' => 'Egyországos bérlet Finnország vasúti hálózatához.', 'image_path' => 'finlan.jpg', 'flag_path' => 'finlan.png', 'is_global' => false],
            ['id' => 14, 'name' => 'Írország', 'description' => 'Egyországos bérlet Írország és Észak-Írország vasúti hálózatához.', 'image_path' => 'irelan.jpg', 'flag_path' => 'irelan.png', 'is_global' => false],
            ['id' => 15, 'name' => 'Csehország', 'description' => 'Egyországos bérlet Csehország vasúti hálózatához.', 'image_path' => 'czech.jpg', 'flag_path' => 'czech.png', 'is_global' => false],
            ['id' => 16, 'name' => 'Észtország', 'description' => 'Egyországos bérlet Észtország vasúti hálózatához.', 'image_path' => 'estoni.jpg', 'flag_path' => 'estoni.png', 'is_global' => false],
            ['id' => 17, 'name' => 'Görögország', 'description' => 'Egyországos bérlet Görögország vasúti hálózatához.', 'image_path' => 'greece.jpg', 'flag_path' => 'greece.png', 'is_global' => false],
            ['id' => 18, 'name' => 'Magyarország', 'description' => 'Egyországos bérlet Magyarország vasúti hálózatához.', 'image_path' => 'hungar.jpg', 'flag_path' => 'hungar.png', 'is_global' => false],
            ['id' => 19, 'name' => 'Portugália', 'description' => 'Egyországos bérlet Portugália vasúti hálózatához.', 'image_path' => 'portug.jpg', 'flag_path' => 'portug.png', 'is_global' => false],
            ['id' => 20, 'name' => 'Románia', 'description' => 'Egyországos bérlet Románia vasúti hálózatához.', 'image_path' => 'romani.jpg', 'flag_path' => 'romani.png', 'is_global' => false],
            ['id' => 21, 'name' => 'Bulgária', 'description' => 'Egyországos bérlet Bulgária vasúti hálózatához.', 'image_path' => 'bulgar.jpg', 'flag_path' => 'bulgar.png', 'is_global' => false],
            ['id' => 22, 'name' => 'Észak-Macedónia', 'description' => 'Egyországos bérlet Észak-Macedónia vasúti hálózatához.', 'image_path' => 'macedo.jpg', 'flag_path' => 'macedo.png', 'is_global' => false],
            ['id' => 23, 'name' => 'Horvátország', 'description' => 'Egyországos bérlet Horvátország vasúti hálózatához.', 'image_path' => 'croati.jpg', 'flag_path' => 'croati.png', 'is_global' => false],
            ['id' => 24, 'name' => 'Lengyelország', 'description' => 'Egyországos bérlet Lengyelország vasúti hálózatához.', 'image_path' => 'poland.jpg', 'flag_path' => 'poland.png', 'is_global' => false],
            ['id' => 25, 'name' => 'Lettország', 'description' => 'Egyországos bérlet Lettország vasúti hálózatához.', 'image_path' => 'latvia.jpg', 'flag_path' => 'latvia.png', 'is_global' => false],
            ['id' => 26, 'name' => 'Litvánia', 'description' => 'Egyországos bérlet Litvánia vasúti hálózatához.', 'image_path' => 'lithua.jpg', 'flag_path' => 'lithua.png', 'is_global' => false],
            ['id' => 27, 'name' => 'Szerbia', 'description' => 'Egyországos bérlet Szerbia vasúti hálózatához.', 'image_path' => 'serbia.jpg', 'flag_path' => 'serbia.png', 'is_global' => false],
            ['id' => 28, 'name' => 'Szlovákia', 'description' => 'Egyországos bérlet Szlovákia vasúti hálózatához.', 'image_path' => 'slovak.jpg', 'flag_path' => 'slovak.png', 'is_global' => false],
            ['id' => 29, 'name' => 'Szlovénia', 'description' => 'Egyországos bérlet Szlovénia vasúti hálózatához.', 'image_path' => 'sloven.jpg', 'flag_path' => 'sloven.png', 'is_global' => false],
            ['id' => 30, 'name' => 'Törökország', 'description' => 'Egyországos bérlet Törökország vasúti hálózatához.', 'image_path' => 'turkey.jpg', 'flag_path' => 'turkey.png', 'is_global' => false],
            ['id' => 31, 'name' => 'Németország', 'description' => 'Egyországos bérlet Németország vasúti hálózatához.', 'image_path' => 'german.jpg', 'flag_path' => 'german.png', 'is_global' => false],
        ]);
    }
}