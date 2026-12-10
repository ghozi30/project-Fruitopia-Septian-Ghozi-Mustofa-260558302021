<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $seedUsers = [
            [
                'email' => 'admin@fruitopia.test',
                'name' => 'Administrator Fruitopia',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '081234567890',
                'address' => 'Fruitopia HQ, Jl. Buah Segar No. 1, Jakarta Pusat',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'pembeli1@fruitopia.test',
                'name' => 'Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '081298765432',
                'address' => 'Jl. Kenanga No. 12, Kebayoran Baru, Jakarta Selatan',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
            [
                'email' => 'pembeli2@fruitopia.test',
                'name' => 'Siti Rahmawati',
                'password' => Hash::make('password'),
                'role' => 'buyer',
                'phone' => '081387654321',
                'address' => 'Jl. Mawar Asri No. 45, Dago, Bandung',
                'is_active' => true,
                'email_verified_at' => now(),
            ],
        ];

        foreach ($seedUsers as $attributes) {
            $user = User::query()->firstOrNew(['email' => $attributes['email']]);
            $user->forceFill($attributes)->save();
        }
    }
}
