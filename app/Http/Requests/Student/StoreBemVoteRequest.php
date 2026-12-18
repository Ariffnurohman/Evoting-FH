<?php

namespace App\Http\Requests\Student;

use App\Models\Candidate;
use App\Models\Election;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class StoreBemVoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'student' && (bool) $this->user()?->is_active;
    }

    public function rules(): array
    {
        $bemElection = Election::where('type', 'bem')->latest('id')->first();
        $electionId = $bemElection?->id ?? 0;

        return [
            'candidate_id' => [
                'required',
                function (string $attribute, mixed $value, Closure $fail) use ($electionId) {
                    if ($value === 'blank') {
                        $verifiedCount = Candidate::where('election_id', $electionId)
                            ->where('status', 'verified')
                            ->count();

                        if ($verifiedCount >= 2) {
                            $fail('Opsi Kotak Kosong tidak tersedia karena pasangan calon BEM terverifikasi sudah berjumlah 2 atau lebih.');
                        }

                        return;
                    }

                    if (! is_numeric($value) || (int) $value <= 0 || (string) (int) $value !== (string) $value) {
                        $fail('Pilihan kandidat tidak valid.');

                        return;
                    }

                    $exists = Candidate::where('id', (int) $value)
                        ->where('election_id', $electionId)
                        ->where('status', 'verified')
                        ->exists();

                    if (! $exists) {
                        $fail('Pasangan calon BEM yang dipilih tidak ditemukan atau belum terverifikasi.');
                    }
                },
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_id.required' => 'Silakan pilih salah satu pasangan calon BEM atau Kotak Kosong terlebih dahulu.',
        ];
    }
}