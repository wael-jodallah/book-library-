<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Novels','Science','History'] as $n) {

    DB::table('categories')->insert([

        'name' => $n, 'created_at' => now(),

        'updated_at' => now()]);

        }
        //
    }
}
