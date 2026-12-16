<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama' => 'Admin Endeisme',
                'email' => 'admin@endeisme.local',
                'password' => 'Endeisme123!',
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );

        User::updateOrCreate(
            ['username' => 'kasir'],
            [
                'nama' => 'Kasir Endeisme',
                'email' => 'kasir@endeisme.local',
                'password' => 'Endeisme123!',
                'role' => 'kasir',
                'status' => 'aktif',
            ]
        );
    }
}