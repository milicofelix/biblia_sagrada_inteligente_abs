<?php

namespace Database\Seeders;

use Database\Seeders\Bible\BibleCatalogSeeder;
use Database\Seeders\Doctrine\DoctrineContentSeeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            BibleCatalogSeeder::class,
            DoctrineContentSeeder::class,
        ]);
    }
}
