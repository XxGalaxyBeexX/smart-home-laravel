<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

// class CategorySeeder extends Seeder
// {
//     /**
//      * Run the database seeds.
//      */
//     public function run(): void
//     {
//         //
//     }
// }
class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Колонки',            'slug' => 'speakers'],
            ['name' => 'Камеры наблюдения',  'slug' => 'cameras'],
            ['name' => 'Умные устройства',   'slug' => 'smart-devices'],
            ['name' => 'Роутеры',            'slug' => 'routers'],
            ['name' => 'Датчики',            'slug' => 'sensors'],
            ['name' => 'Прочее',             'slug' => 'other'],
            ['name' => 'Аксессуары',         'slug' => 'accessories'],
        ];

        foreach ($items as $it) {
            DB::table('categories')->updateOrInsert(
                ['slug' => $it['slug']],
                ['name' => $it['name'], 'slug' => $it['slug']]
            );
        }
    }
}