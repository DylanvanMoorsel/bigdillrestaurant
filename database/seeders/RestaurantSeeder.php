<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RestaurantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('restaurants')->insert([
    [
        'naam' => 'Pizza Plaza',
        'categorie' => 'Italiaans',
        'bezorgtijd' => 30,
    ],
    [
        'naam' => 'Sushi World',
        'categorie' => 'Japans',
        'bezorgtijd' => 45,
    ]
]);
    }
}
