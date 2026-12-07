<?php

namespace App\Modules\Patient\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePublicComplaintRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:25'],
            'category' => ['required', 'string'],
            'subject' => ['nullable', 'string', 'max:255'],
            'message' => ['required', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,doc,docx', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'category.required' => 'Jenis masukan / kategori pengaduan wajib dipilih.',
            'message.required' => 'Isi pesan / pengaduan wajib diisi.',
            'attachment.max' => 'Ukuran berkas bukti dukung maksimal 5MB.',
            'attachment.mimes' => 'Format berkas bukti dukung harus berupa JPG, PNG, PDF, atau DOCX.',
        ];
    }
}
