<?php

namespace App\Http\Requests\Admin;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nim' => trim((string) $this->input('nim')),
            'name' => trim((string) $this->input('name')),
            'email' => $this->filled('email') ? trim((string) $this->input('email')) : null,
            'phone' => $this->filled('phone') ? trim((string) $this->input('phone')) : null,
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    public function rules(): array
    {
        /** @var User|null $student */
        $student = $this->route('student');
        $studentId = $student?->id;

        return [
            'nim' => ['required', 'string', 'max:30', 'regex:/^[A-Za-z0-9]+$/', Rule::unique('users', 'nim')->ignore($studentId)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255', Rule::unique('users', 'email')->ignore($studentId)],
            'study_program' => ['required', 'string', 'max:100'],
            'faculty' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
            'student_status' => ['required', Rule::in(['active', 'inactive', 'leave', 'graduated'])],
            'is_active' => ['required', 'boolean'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM mahasiswa wajib diisi.',
            'nim.regex' => 'NIM hanya boleh berisi huruf dan angka tanpa spasi.',
            'nim.unique' => 'NIM tersebut sudah terdaftar pada akun lain.',
            'name.required' => 'Nama lengkap mahasiswa wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan.',
            'study_program.required' => 'Program studi wajib diisi.',
            'faculty.required' => 'Fakultas wajib diisi.',
            'student_status.required' => 'Status kemahasiswaan wajib dipilih.',
            'student_status.in' => 'Status kemahasiswaan tidak valid.',
            'password.min' => 'Password baru minimal terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ];
    }
}