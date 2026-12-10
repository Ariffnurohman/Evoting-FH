<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Student;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::updateOrCreate(
            ['nim' => '230001'],
            [
                'name' => 'Mahasiswa Contoh',
                'email' => null,
                'password' => Hash::make('mahasiswa12345'),
                'role' => 'student',
                'is_active' => true,
            ]
        );

        Student::updateOrCreate(
            ['user_id' => $user->id],
            [
                'study_program' => 'Ilmu Hukum',
                'faculty' => 'Fakultas Hukum',
                'phone' => '081234567890',
                'student_status' => 'active',
            ]
        );
    }
}
