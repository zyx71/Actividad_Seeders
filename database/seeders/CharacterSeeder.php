<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 

class CharacterSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('characters')->insert([
            ['id' => 1, 'name' => 'Spider-Man', 'real_name' => 'Peter Benjamin Parker', 'gender' => 'Male', 'id_universe' => 4],
            ['id' => 2, 'name' => 'Hulk', 'real_name' => 'Robert Bruce Banner', 'gender' => 'Male', 'id_universe' => 4],
            ['id' => 3, 'name' => 'Captain America', 'real_name' => 'Steven Rogers', 'gender' => 'Male', 'id_universe' => 4],
            ['id' => 4, 'name' => 'Superman', 'real_name' => 'Clark Kent', 'gender' => 'Male', 'id_universe' => 2],
            ['id' => 5, 'name' => 'Batman', 'real_name' => 'Bruce Wayne', 'gender' => 'Male', 'id_universe' => 1],
            ['id' => 6, 'name' => 'Scarlet Spider', 'real_name' => 'Ben Reilly', 'gender' => 'Male', 'id_universe' => 5],
            ['id' => 7, 'name' => 'Wonder Woman', 'real_name' => 'Diana Prince', 'gender' => 'Female', 'id_universe' => 1],
            ['id' => 8, 'name' => 'Doomsday', 'real_name' => 'Not Applicable', 'gender' => 'Male', 'id_universe' => 3],
            ['id' => 9, 'name' => 'Scarlet Witch', 'real_name' => 'Wanda Maximoff', 'gender' => 'Female', 'id_universe' => 5],
            ['id' => 10, 'name' => 'Night Wing', 'real_name' => 'Dick Grayson', 'gender' => 'Male', 'id_universe' => 3],
        ]);
    }
}

