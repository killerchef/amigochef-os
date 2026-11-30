<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $this->call([
            InventoryContextSeeder::class,
        ]);

        User::query()->updateOrCreate(
            ['email' => 'chef@amigochef.local'],
            [
                'name' => 'Chef Amigo',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );
    }
}
