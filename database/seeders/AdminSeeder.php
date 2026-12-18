<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'kpumfhunsika02@gmail.com'],
            [
                'name' => 'Admin KPUM FH UNSIKA',
                'role' => 'admin',
                'password' => Hash::make('password1234'),
            ]
        );
    }
}
