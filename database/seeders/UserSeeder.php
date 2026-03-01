<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Admin Apotek',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('admin#1234'),
            'role' => 'admin',
        ]);

        \App\Models\User::create([
            'name' => 'Kasir',
            'email' => 'kasir@gmail.com',
            'password' => bcrypt('#kasir1234'),
            'role' => 'kasir',
        ]);

        \App\Models\User::create([
            'name' => 'Manager',
            'email' => 'manager@gmail.com',
            'password' => bcrypt('manager1234#'),
            'role' => 'manager',
        ]);
    }
}

