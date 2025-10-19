<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Ensure default seeding includes PersonSeeder
        $this->call([
            PersonSeeder::class,
        ]);
    }
}
