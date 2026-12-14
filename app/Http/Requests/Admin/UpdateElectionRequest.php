<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateElectionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'name' => trim((string) $this->input('name')),
            'academic_year' => trim((string) $this->input('academic_year')),
            'description' => $this->filled('description') ? trim((string) $this->input('description')) : null,
            'starts_at' => $this->filled('starts_at') ? $this->input('starts_at') : null,
            'ends_at' => $this->filled('ends_at') ? $this->input('ends_at') : null,
        ]);
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(['bem', 'blm'])],
            'academic_year' => ['required', 'string', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => [
                'nullable',
                'date',
                Rule::when($this->filled('starts_at'), ['after:starts_at']),
            ],
            'status' => ['required', Rule::in(['draft', 'open', 'closed'])],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama periode pemilihan wajib diisi.',
            'type.required' => 'Jenis pemilihan (BEM atau BLM) wajib dipilih.',
            'type.in' => 'Jenis pemilihan tidak valid.',
            'academic_year.required' => 'Tahun akademik wajib diisi.',
            'starts_at.date' => 'Format waktu mulai voting tidak valid.',
            'ends_at.date' => 'Format waktu berakhir voting tidak valid.',
            'ends_at.after' => 'Waktu berakhir voting harus lebih lambat dari waktu mulai.',
            'status.required' => 'Status pemilihan wajib dipilih.',
            'status.in' => 'Status pemilihan tidak valid.',
        ];
    }
}