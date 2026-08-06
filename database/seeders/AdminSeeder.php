<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminSeeder extends Seeder
{
    public function run()
    {
        Admin::firstOrCreate(
            ['email' => 'admin@library.com'],
            [
                'name'     => 'Admin',
                'email'    => 'admin@library.com',
                'password' => Hash::make('admin123'),
            ]
        );
    }
}
