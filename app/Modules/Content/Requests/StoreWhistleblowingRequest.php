<?php

namespace App\Modules\Content\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreWhistleblowingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isAnonymous = $this->boolean('is_anonymous');

        return [
            'is_anonymous' => ['nullable', 'boolean'],
            'reporter_name' => [$isAnonymous ? 'nullable' : 'required', 'string', 'max:255'],
            'reporter_contact' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'incident_date' => ['required', 'date'],
            'reported_party' => ['required', 'string', 'max:255'],
            'incident_location' => ['required', 'string', 'max:255'],
            'chronology' => ['required', 'string', 'min:15'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,docx,doc', 'max:5120'],
            'consent' => ['required', 'accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Nama lengkap wajib diisi jika Anda tidak memilih opsi anonim.',
            'reporter_contact.required' => 'Nomor WhatsApp atau Email wajib diisi untuk konfirmasi tindak lanjut.',
            'category.required' => 'Kategori pelanggaran wajib dipilih.',
            'incident_date.required' => 'Perkiraan tanggal kejadian wajib diisi.',
            'incident_date.date' => 'Format tanggal kejadian tidak valid.',
            'reported_party.required' => 'Nama atau jabatan terlapor wajib diisi.',
            'incident_location.required' => 'Lokasi kejadian (gedung/ruangan/unit kerja) wajib diisi.',
            'chronology.required' => 'Uraian kronologi kejadian (4W + 1H) wajib dijelaskan.',
            'chronology.min' => 'Uraian kronologi kejadian minimal 15 karakter agar informasi cukup jelas.',
            'attachment.max' => 'Ukuran file bukti maksimal 5 MB.',
            'attachment.mimes' => 'Format file bukti yang diterima adalah JPG, PNG, PDF, atau DOCX.',
            'consent.required' => 'Anda harus mencentang pernyataan komitmen integritas dan kebenaran informasi.',
            'consent.accepted' => 'Anda harus mencentang pernyataan komitmen integritas dan kebenaran informasi.',
        ];
    }
}
