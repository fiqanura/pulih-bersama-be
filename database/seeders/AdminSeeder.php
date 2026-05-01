<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Admin Pulih Bersama',
            'email'    => 'admin@pulihbersama.com',
            'phone'    => '08123456789',
            'password' => Hash::make('admin123'),
            'role'     => 'admin', 
        ]);
    }
}