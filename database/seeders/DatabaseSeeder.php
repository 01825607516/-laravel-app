<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // অ্যাডমিন ১ (প্রধান অ্যাডমিন)
        User::create([
            'name' => 'Main Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // অ্যাডমিন ২ (এইচআর ম্যানেজার - ইনিও অ্যাডমিন প্যানেল পাবেন)
        User::create([
            'name' => 'HR Manager (Admin 2)',
            'email' => 'hr@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin', // রোল কিন্তু admin-ই থাকছে
        ]);

        // ইমপ্লয়ি ১
        User::create([
            'name' => 'John Doe',
            'email' => 'employee1@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);

        // ইমপ্লয়ি ২
        User::create([
            'name' => 'Jane Smith',
            'email' => 'employee2@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
        ]);
    }
}