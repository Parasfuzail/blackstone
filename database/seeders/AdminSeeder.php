<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Admin::create([
            'firstName' => 'super',
            'lastName' => 'admin',
            'email' => 'blackstone@yopmail.com',
            'password' => Hash::make('Test@123'), // Securely hashed password
        ]);
    }
}
