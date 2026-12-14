<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@admin.com',
            'password' => Hash::make('admin1234'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
        
        User::create([
            'name' => 'Employee User',
            'email' => 'employee@employee.com',
            'password' => Hash::make('employee1234'),
            'role' => 'employee',
            'email_verified_at' => now(),
        ]);
    }
}