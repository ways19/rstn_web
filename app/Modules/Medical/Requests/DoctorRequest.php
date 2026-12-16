<?php

namespace App\Modules\Medical\Requests;

use Illuminate\Foundation\Http\FormRequest;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage_doctors') ?? false;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'speciality' => ['required', 'string'],
            'sub_speciality' => ['nullable', 'string'],
            'poli' => ['required', 'string'],
            'room_location' => ['nullable', 'string', 'max:150'],
            'clinical_profile' => ['nullable', 'string'],
            'clinical_focus' => ['nullable'],
            'schedule' => ['required', 'string'],
            'days' => ['nullable', 'array'],
            'education' => ['nullable'],
            'experience' => ['nullable'],
            'training' => ['nullable'],
            'photo_source' => ['nullable', 'in:upload,url'],
            'photo' => ['nullable', 'string'],
            'photo_url' => ['nullable', 'string'],
            'photo_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:1024'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'photo_file.max' => 'Ukuran berkas foto dokter maksimal 1 MB (1.024 KB).',
            'photo_file.image' => 'Berkas harus berupa gambar yang valid (JPG, JPEG, PNG, atau WEBP).',
            'photo_file.mimes' => 'Format foto dokter harus berformat JPG, JPEG, PNG, atau WEBP.',
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => 'nama lengkap & gelar',
            'speciality' => 'spesialisasi',
            'sub_speciality' => 'sub-spesialisasi',
            'poli' => 'poliklinik tujuan',
            'schedule' => 'jadwal praktik',
            'photo_file' => 'berkas foto dokter',
            'photo_url' => 'URL foto dokter',
        ];
    }
}
