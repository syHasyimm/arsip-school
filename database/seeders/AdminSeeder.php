<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@arsip.test'],
            [
                'name' => 'Administrator',
                'nip' => '000000000000000001',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'jabatan' => 'Administrator Sistem',
                'is_active' => true,
            ]
        );
    }
}
