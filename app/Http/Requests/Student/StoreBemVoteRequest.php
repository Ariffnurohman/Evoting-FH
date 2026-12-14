<?php

namespace App\Http\Requests\Student;

use Illuminate\Foundation\Http\FormRequest;

class StoreBemVoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'student' && (bool) $this->user()?->is_active;
    }

    public function rules(): array
    {
        return [
            'candidate_id' => ['required', 'integer', 'exists:candidates,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_id.required' => 'Silakan pilih salah satu pasangan calon BEM terlebih dahulu.',
            'candidate_id.integer' => 'Pilihan kandidat tidak valid.',
            'candidate_id.exists' => 'Pasangan calon BEM yang dipilih tidak ditemukan.',
        ];
    }
}