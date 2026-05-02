<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PersonSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jsonData = file_get_contents(database_path('seeders/person_data.json'));
        $people = json_decode($jsonData, true);

        foreach ($people as $person) {
            DB::table('person')->insert([
                'name'       => $person['name'],
                'birthday'   => $person['birthday'],
                'sex'        => $person['sex'],
                'department' => $person['department'],
                'role'       => $person['role'],
                'phone'      => $person['phone_number'],
                'age'        => $person['age'],
                  ]);
            }
    }
}