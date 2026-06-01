<?php

namespace Database\Seeders;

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
        // Seed Users
        User::create([
            'name' => 'Walter White',
            'username' => 'employee1',
            'email' => 'walter@example.com',
            'password' => bcrypt('password'),
            'role' => 'PEGAWAI',
        ]);

        User::create([
            'name' => 'Jesse Pinkman',
            'username' => 'employee2',
            'email' => 'jesse@example.com',
            'password' => bcrypt('password'),
            'role' => 'PEGAWAI',
        ]);

        User::create([
            'name' => 'Jane Doe',
            'username' => 'sdm1',
            'email' => 'jane@example.com',
            'password' => bcrypt('password'),
            'role' => 'SDM',
        ]);

        // Seed Cities
        \App\Models\City::create([
            'name' => 'Bandung',
            'latitude' => -6.917500,
            'longitude' => 107.619100,
            'province' => 'Jawa Barat',
            'island' => 'Jawa',
            'is_foreign' => false,
        ]);

        \App\Models\City::create([
            'name' => 'Lembang',
            'latitude' => -6.824400,
            'longitude' => 107.616700,
            'province' => 'Jawa Barat',
            'island' => 'Jawa',
            'is_foreign' => false,
        ]);

        \App\Models\City::create([
            'name' => 'Jakarta',
            'latitude' => -6.208800,
            'longitude' => 106.845600,
            'province' => 'DKI Jakarta',
            'island' => 'Jawa',
            'is_foreign' => false,
        ]);

        \App\Models\City::create([
            'name' => 'Surabaya',
            'latitude' => -7.257500,
            'longitude' => 112.752100,
            'province' => 'Jawa Timur',
            'island' => 'Jawa',
            'is_foreign' => false,
        ]);

        \App\Models\City::create([
            'name' => 'Medan',
            'latitude' => 3.595200,
            'longitude' => 98.672200,
            'province' => 'Sumatera Utara',
            'island' => 'Sumatera',
            'is_foreign' => false,
        ]);

        \App\Models\City::create([
            'name' => 'Singapore',
            'latitude' => 1.352100,
            'longitude' => 103.819800,
            'province' => 'Singapore',
            'island' => 'Singapore',
            'is_foreign' => true,
        ]);

        \App\Models\City::create([
            'name' => 'Tokyo',
            'latitude' => 35.676200,
            'longitude' => 139.650300,
            'province' => 'Tokyo',
            'island' => 'Honshu',
            'is_foreign' => true,
        ]);
    }
}
