<?php

namespace Database\Seeders;

use App\Models\Grandmaster;
use Illuminate\Database\Seeder;

class GrandmasterSeeder extends Seeder
{
    public function run(): void
    {
        $grandmasters = [
            ['name'=>'Гукеш Доммараджу','country'=>'Индия','birth_date'=>'2006-05-29','max_rating'=>2794,'tournament'=>'Турнир претендентов FIDE 2024','result'=>9.0,'image'=>'grandmasters/gukesh.jpg'],
            ['name'=>'Хикару Накамура','country'=>'США','birth_date'=>'1987-12-09','max_rating'=>2816,'tournament'=>'Турнир претендентов FIDE 2024','result'=>8.5,'image'=>'grandmasters/nakamura.jpg'],
            ['name'=>'Ян Непомнящий','country'=>'Россия','birth_date'=>'1990-07-14','max_rating'=>2800,'tournament'=>'Турнир претендентов FIDE 2024','result'=>8.5,'image'=>'grandmasters/nepomniachtchi.jpg'],
            ['name'=>'Фабиано Каруана','country'=>'США','birth_date'=>'1992-07-30','max_rating'=>2844,'tournament'=>'Турнир претендентов FIDE 2024','result'=>8.5,'image'=>'grandmasters/caruana.jpg'],
            ['name'=>'Рамешбабу Прагнанандха','country'=>'Индия','birth_date'=>'2005-08-10','max_rating'=>2785,'tournament'=>'Турнир претендентов FIDE 2024','result'=>7.0,'image'=>'grandmasters/praggnanandhaa.jpg'],
        ];

        foreach ($grandmasters as $grandmaster) {
            Grandmaster::updateOrCreate(['name' => $grandmaster['name']], $grandmaster);
        }
    }
}
