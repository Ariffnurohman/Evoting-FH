<?php

namespace App\Http\Requests\Committee;

use App\Models\Candidate;
use App\Models\Election;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBlmCandidateRequest extends FormRequest
{
    public function authorize(): bool
    {
        if ($this->user()?->role !== 'committee') {
            return false;
        }

        $blmElection = Election::where('type', 'blm')->latest('id')->first();

        return $blmElection !== null && ! in_array($blmElection->status, ['open', 'closed'], true);
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'chairman_name' => trim((string) $this->input('chairman_name')),
            'vice_chairman_name' => trim((string) $this->input('vice_chairman_name')),
            'vision' => trim((string) $this->input('vision')),
            'mission' => trim((string) $this->input('mission')),
        ]);
    }

    public function rules(): array
    {
        /** @var Candidate|null $candidate */
        $candidate =$this->route('candidate');
        $electionId =$candidate?->election_id ?? 0;

        return [
            'candidate_number' => [
                'required',
                'integer',
                'min:1',
                'max:99',
                Rule::unique('candidates', 'candidate_number')
                    ->where('election_id', $electionId)
                    ->ignore($candidate?->id),
            ],
            'chairman_name' => ['required', 'string', 'max:255'],
            'vice_chairman_name' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'vision' => ['required', 'string', 'max:5000'],
            'mission' => ['required', 'string', 'max:10000'],
        ];
    }

    public function messages(): array
    {
        return [
            'candidate_number.required' => 'Nomor urut pasangan calon BLM wajib diisi.',
            'candidate_number.integer' => 'Nomor urut harus berupa angka.',
            'candidate_number.min' => 'Nomor urut minimal 1.',
            'candidate_number.unique' => 'Nomor urut tersebut sudah digunakan oleh pasangan calon BLM lain.',
            'chairman_name.required' => 'Nama Calon Ketua BLM wajib diisi.',
            'vice_chairman_name.required' => 'Nama Calon Wakil Ketua BLM wajib diisi.',
            'photo.image' => 'File foto kandidat harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
            'vision.required' => 'Visi pasangan calon BLM wajib diisi.',
            'mission.required' => 'Misi pasangan calon BLM wajib diisi.',
        ];
    }
}