<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            RolePermissionSeeder::class,
            UserSeeder::class,
            // Real data from hokbuild.com (requires running: php artisan hok:scrape)
            HokDataSeeder::class,
            ArcanaSeeder::class,
            ItemSeeder::class,
            BuildSeeder::class,
            TierListSeeder::class,
            PatchNoteSeeder::class,
        ]);
    }
}
