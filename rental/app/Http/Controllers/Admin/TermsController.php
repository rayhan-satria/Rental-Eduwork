<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class TermsController extends Controller
{
    // Tag HTML yang boleh disimpan. Selain ini (misalnya <script>) dibuang.
    private const TAG_BOLEH = '<p><br><ol><ul><li><strong><b><em><i><u><hr><h2><h3><h4><div><span>';

    public function edit()
    {
        // Yang diedit: versi terakhir dari admin, atau isi bawaan kalau belum pernah diedit
        $termsHtml = Setting::get('terms_html')
            ?: view('terms._default', ['dpPercent' => Setting::dpPercent()])->render();

        return view('admin.terms.edit', compact('termsHtml'));
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            ['terms_html' => ['required', 'string', 'max:200000']],
            [],
            ['terms_html' => 'Syarat dan ketentuan']
        );

        Setting::set('terms_html', $this->bersihkan($data['terms_html']));

        ActivityLog::record('syarat.ubah', 'Mengubah isi Syarat dan Ketentuan');

        return redirect()
            ->route('terms.index')
            ->with('success', 'Syarat dan ketentuan berhasil diperbarui.');
    }

    // Hapus hasil edit, halaman kembali memakai isi bawaan
    public function reset()
    {
        Setting::where('key', 'terms_html')->delete();

        ActivityLog::record('syarat.reset', 'Mengembalikan Syarat dan Ketentuan ke isi bawaan');

        return redirect()
            ->route('terms.index')
            ->with('success', 'Syarat dan ketentuan dikembalikan ke isi bawaan.');
    }

    // Buang tag dan atribut yang bisa dipakai menyisipkan skrip
    private function bersihkan(string $html): string
    {
        $html = strip_tags($html, self::TAG_BOLEH);
        $html = preg_replace('/\son\w+\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);
        $html = preg_replace('/\s(href|src|style|contenteditable)\s*=\s*("[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $html);

        return trim($html);
    }
}
