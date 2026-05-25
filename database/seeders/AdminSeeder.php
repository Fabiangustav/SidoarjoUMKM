<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminSeeder extends Seeder
{
    public function run()
    {
        User::firstOrCreate(
            ['email' => 'admin@sidoarjoumkm.go.id'],
            [
                'name'     => 'Admin Dinas Koperasi',
                'email'    => 'admin@sidoarjoumkm.go.id',
                'password' => Hash::make('Admin@2024'),
                'role'     => 'admin',
            ]
        );
    }
}