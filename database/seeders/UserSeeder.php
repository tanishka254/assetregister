<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         User::create([
        'name' => 'PD HR',
        'email' => 'pdhr@example.com',
        'password' => Hash::make('password'),
        'role' => 'PD_HR'
    ]);

    User::create([
        'name' => 'Manager Finance',
        'email' => 'manager@example.com',
        'password' => Hash::make('password'),
        'role' => 'Manager_Finance'
    ]);

    User::create([
        'name' => 'COO',
        'email' => 'coo@example.com',
        'password' => Hash::make('password'),
        'role' => 'COO'
    ]);
    }
}
