<?php

namespace Database\Seeders;

use App\Models\{User, Service};
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@laundry.test',
            'password' => Hash::make('password'),
            'email_verified_at' => now(),
        ]);

        Service::insert([
            ['nama' => 'Cuci Kering',     'harga_per_kg' => 6000,  'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Cuci Setrika',    'harga_per_kg' => 8000,  'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Setrika Saja',    'harga_per_kg' => 5000,  'created_at' => now(), 'updated_at' => now()],
            ['nama' => 'Express 1 Hari',  'harga_per_kg' => 12000, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}