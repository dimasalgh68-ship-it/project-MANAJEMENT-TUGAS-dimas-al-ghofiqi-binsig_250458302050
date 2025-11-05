<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /** 
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::create([
            'nama' => 'Brodims',
            'email' => 'admin@gmail.com',
            'jabatan' => 'admin',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'Bromuda',
            'email' => 'bromuda@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'Bima',
            'email' => 'bima@gmail.com',
            'jabatan' => 'karyawan',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
        User::create([
            'nama' => 'Administrator',
            'email' => 'admin123@gmail.com',
            'jabatan' => 'admin',
            'password' => Hash::make('123456789'),
            'is_tugas' => false,
        ]);
    }
}
