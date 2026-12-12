<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@studio.test'],
            [
                'name' => 'Admin Studio',
                'password' => 'password',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'klien@studio.test'],
            [
                'name' => 'Klien Studio',
                'password' => 'password',
                'role' => 'user',
            ]
        );
    }
}
