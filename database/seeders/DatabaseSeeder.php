<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    // Seeded rows do not go through the change feed: Tarandaly downloads the records of a table
    // when it is imported, then follows the changes made afterwards.
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Users that tokens can act as (--user=<id>), to see App\Policies\InvoicePolicy at work.
        User::factory()->create(['name' => 'Manager', 'email' => 'manager@example.com', 'is_manager' => true]);
        User::factory()->create(['name' => 'Clerk', 'email' => 'clerk@example.com']);

        $this->call([
            CountrySeeder::class,
            ShopSeeder::class,
        ]);
    }
}
