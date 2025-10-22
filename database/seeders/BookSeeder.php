<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Illuminate\Support\Facades\DB;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        for ($i = 1; $i <= 100000; $i++) {
            DB::table('books')->insert([
                'title' => $faker->sentence(3),
                'author_id' => $faker->numberBetween(1, 1000),
                'category_id' => $faker->numberBetween(1, 3000),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
