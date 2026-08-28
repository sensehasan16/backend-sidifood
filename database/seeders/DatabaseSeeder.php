<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\User::firstOrCreate(
            ['email' => 'azis@sidifood.id'],
            [
                'name' => 'Azis',
                'password' => \Illuminate\Support\Facades\Hash::make('password123'),
            ]
        );

        $this->call([
            FoodSeeder::class,
        ]);
    }
}