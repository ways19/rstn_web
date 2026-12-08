<?php

namespace App\Modules\Content\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Modules\Content\Services\ZonaIntegritasDataService;
use Illuminate\Http\Request;

class AdminZonaIntegritasController extends Controller
{
    public function edit()
    {
        $data = ZonaIntegritasDataService::get();

        return view('admin.content.zona-integritas.edit', compact('data'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'intro_title' => ['required', 'string', 'max:255'],
            'intro_desc' => ['required', 'string', 'max:2000'],
            'documents' => ['required', 'array', 'size:5'],
            'documents.*.key' => ['required', 'string', 'max:100'],
            'documents.*.tab_label' => ['required', 'string', 'max:40'],
            'documents.*.title' => ['required', 'string', 'max:255'],
            'documents.*.description' => ['nullable', 'string', 'max:1000'],
            'documents.*.document_url' => ['nullable', 'string', 'max:1000'],
            'documents.*.image' => ['nullable', 'string', 'max:1000'],
            'documents.*.remove_image' => ['nullable', 'boolean'],
            'documents.*.action_label' => ['nullable', 'string', 'max:100'],
            'documents.*.action_url' => ['nullable', 'string', 'max:1000'],
            'zi_files.*.document_file' => ['nullable', 'file', 'mimes:pdf', 'max:20480'],
            'zi_files.*.image_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ]);

        ZonaIntegritasDataService::save(
            $request->only(['intro_title', 'intro_desc', 'documents']),
            $request
        );

        return redirect()
            ->route('admin.zona-integritas.edit')
            ->with('success', 'Konten Zona Integritas berhasil disimpan.');
    }
}
