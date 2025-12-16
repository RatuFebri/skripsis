<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'admin',
            'username' => 'admin',
            'password' => Hash::make('password'),
        ]);
        $admin->assignRole('admin');

        
        $prodi = User::create([
            'name' => 'prodi',
            'username' => 'prodi',
            'password' => Hash::make('password'),
        ]);
        $prodi->assignRole('prodi');

        $mahasiswa = User::create([
            'name' => 'mahasiswa',
            'username' => 'mahasiswa',
            'password' => Hash::make('password'),
        ]);
        $mahasiswa->assignRole('mahasiswa');

        $staffperpus = User::create([
            'name' => 'staffperpus',
            'username' => 'staffperpus',
            'password' => Hash::make('password'),
        ]);
        $staffperpus->assignRole('staffperpus');
    
    }
}