<?php

namespace App\Modules\Content\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BannerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('manage_banners') ?? false;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string'],
            'image_source' => ['nullable', 'in:upload,url'],
            'image_file' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'image_url' => ['nullable', 'string'],
            'cta_text' => ['nullable', 'string', 'max:100'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'cta_text2' => ['nullable', 'string', 'max:100'],
            'cta_link2' => ['nullable', 'string', 'max:255'],
            'order' => ['nullable', 'integer'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Judul banner wajib diisi.',
            'image_file.image' => 'Berkas harus berupa gambar yang valid (JPG, JPEG, PNG, atau WEBP).',
            'image_file.mimes' => 'Format gambar harus berupa JPG, JPEG, PNG, atau WEBP.',
            'image_file.max' => 'Ukuran berkas gambar banner maksimal 3 MB (3.072 KB).',
        ];
    }
}
