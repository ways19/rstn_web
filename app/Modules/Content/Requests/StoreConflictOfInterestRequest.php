<?php

namespace App\Modules\Content\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConflictOfInterestRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_name' => ['required', 'string', 'max:255'],
            'reporter_type' => ['required', 'string', 'max:100'],
            'reporter_nip_nik' => ['required', 'string', 'max:100'],
            'reporter_phone' => ['required', 'string', 'max:150'],
            'reported_party_name' => ['required', 'string', 'max:255'],
            'chronology' => ['required', 'string', 'min:5'],
            'proposed_handling' => ['nullable', 'string'],
            'attachment' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf,docx,doc', 'max:5120'],
            'report_type' => ['nullable', 'string', 'in:deklarasi,laporan'],
            'is_anonymous' => ['nullable', 'boolean'],
            'category' => ['nullable', 'string', 'max:150'],
            'incident_date' => ['nullable', 'date'],
            'incident_location' => ['nullable', 'string', 'max:255'],
            'consent' => ['nullable'],
        ];
    }

    public function messages(): array
    {
        return [
            'reporter_name.required' => 'Nama lengkap wajib diisi.',
            'reporter_type.required' => 'Status pelapor wajib dipilih.',
            'reporter_nip_nik.required' => 'NIP / NIK / Nomor Identitas wajib diisi.',
            'reporter_phone.required' => 'Nomor WhatsApp / Email wajib diisi untuk kontak tindak lanjut.',
            'reported_party_name.required' => 'Nama / Jabatan pegawai RSUD yang terkait situasi ini wajib diisi.',
            'chronology.required' => 'Uraian situasi / potensi konflik kepentingan wajib dijelaskan.',
            'chronology.min' => 'Uraian situasi minimal 5 karakter.',
            'attachment.max' => 'Ukuran berkas bukti dukung maksimal 5 MB.',
            'attachment.mimes' => 'Format berkas pendukung harus berupa JPG, PNG, PDF, atau DOCX.',
        ];
    }
}
