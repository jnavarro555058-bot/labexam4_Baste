<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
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
        User::factory()->create([
            'name' => 'Administrator',
            'username' => 'admin',
            'email' => 'admin@example.com',
        ]);

        Menu::create([ 'name' => 'Jasmine Rice', 'category' => 'White Rice', 'price_per_kilo' => 120.00, 'stock' => 150 ]);
        Menu::create([ 'name' => 'Dinorado', 'category' => 'White Rice', 'price_per_kilo' => 135.00, 'stock' => 120 ]);
        Menu::create([ 'name' => 'Sinandomeng', 'category' => 'Aromatic Rice', 'price_per_kilo' => 145.00, 'stock' => 100 ]);
        Menu::create([ 'name' => 'Brown Rice', 'category' => 'Healthy Rice', 'price_per_kilo' => 160.00, 'stock' => 80 ]);
    }
}
