<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class TermsController extends Controller
{
    public function index()
    {
        // Baris pengaturan berisi syarat yang sudah diedit admin (kalau ada)
        $setting = Setting::where('key', 'terms_html')->first();
        $termsHtml = $setting?->value;

        return view('terms.index', [
            'termsHtml' => $termsHtml,
            'dpPercent' => Setting::dpPercent(),
            'updatedAt' => $termsHtml
                ? $setting->updated_at->translatedFormat('d F Y')
                : '04 Desember 2026',
        ]);
    }
}
