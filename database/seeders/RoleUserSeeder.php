<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@portal.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('Admin12345!'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'penulis@portal.test'],
            [
                'name' => 'Penulis Berita',
                'password' => Hash::make('Penulis12345!'),
                'role' => 'penulis',
            ]
        );
    }
}