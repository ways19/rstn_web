<?php

namespace App\Modules\Medical\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Speciality;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminSpecialityController extends Controller
{
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:150'],
        ], [
            'name.required' => 'Nama spesialisasi wajib diisi.',
        ]);

        $name = trim(preg_replace('/\s+/', ' ', $validated['name']));

        $existing = Speciality::whereRaw('LOWER(name) = ?', [mb_strtolower($name)])->first();
        $speciality = $existing ?? Speciality::create(['name' => $name, 'is_active' => true]);

        if ($existing && ! $existing->is_active) {
            $existing->update(['is_active' => true]);
        }

        return response()->json(['name' => $speciality->name]);
    }
}
