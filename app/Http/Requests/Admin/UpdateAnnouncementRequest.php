<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAnnouncementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    protected function prepareForValidation(): void
    {
        $driveUrl = trim((string) $this->input('drive_url'));
        $docLabel = trim((string) $this->input('document_label'));

        $this->merge([
            'title' => trim((string) $this->input('title')),
            'content' => trim((string) $this->input('content')),
            'drive_url' => $driveUrl !== '' ? $driveUrl : null,
            'document_label' => $docLabel !== '' ? $docLabel : null,
            'remove_image' => $this->boolean('remove_image'),
        ]);
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'max:15000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'remove_image' => ['nullable', 'boolean'],
            'drive_url' => ['nullable', 'url:https', 'max:2048'],
            'document_label' => ['nullable', 'string', 'max:120'],
            'status' => ['required', Rule::in(['draft', 'published'])],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul pengumuman wajib diisi.',
            'title.max' => 'Judul pengumuman maksimal 255 karakter.',
            'content.required' => 'Isi pengumuman wajib diisi.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 4 MB.',
            'drive_url.url' => 'Link dokumen harus berupa tautan URL yang valid (diawali https://).',
            'drive_url.max' => 'Link dokumen maksimal 2048 karakter.',
            'document_label.max' => 'Nama jenis dokumen maksimal 120 karakter.',
            'status.required' => 'Status publikasi pengumuman wajib dipilih.',
            'status.in' => 'Status publikasi tidak valid.',
        ];
    }
}