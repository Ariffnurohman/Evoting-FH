<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class CommitteeSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'panitia@evoting.test'],
            [
                'nim' => null,
                'name' => 'Panitia Pemilihan',
                'password' => Hash::make('panitia12345'),
                'role' => 'committee',
                'is_active' => true,
            ]
        );
    }
}
