<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class UniverseSeeder extends Seeder
{

public function run(): void
{
    \DB::table('universes')->delete();

    \DB::table('universes')->insert([
        ['id' => 1, 'universe' => 'U1', 'company' => 'DC', 'age' => 'silvery'],
        ['id' => 2, 'universe' => 'U2', 'company' => 'DC', 'age' => 'golden'],
        ['id' => 3, 'universe' => 'U3', 'company' => 'DC', 'age' => 'modern'],
        ['id' => 4, 'universe' => 'U4', 'company' => 'Marvel', 'age' => 'silvery'],
        ['id' => 5, 'universe' => 'U5', 'company' => 'Marvel', 'age' => 'modern'],
    ]);
}

}

