<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function edit()
    {
        return view('admin.settings.edit', [
            'dpPercent' => Setting::dpPercent(),
            'lateGraceMinutes' => Setting::lateGraceMinutes(),
            'lateFeePerHour' => Setting::lateFeePerHour(),
            'lateDailyAfterHours' => Setting::lateDailyAfterHours(),
        ]);
    }

    public function update(Request $request)
    {
        $data = $request->validate(
            [
                'dp_percent' => ['required', 'integer', 'min:1', 'max:100'],
                'late_grace_minutes' => ['required', 'integer', 'min:0', 'max:120'],
                'late_fee_per_hour' => ['required', 'integer', 'min:0'],
                'late_daily_after_hours' => ['required', 'integer', 'min:1', 'max:24'],
            ],
            [],
            [
                'dp_percent' => 'Persen DP',
                'late_grace_minutes' => 'Toleransi telat',
                'late_fee_per_hour' => 'Denda per jam',
                'late_daily_after_hours' => 'Batas jam',
            ]
        );

        // Catat pengaturan yang berubah, lengkap dengan nilai lama dan baru
        $perubahan = [];
        foreach (['dp_percent', 'late_grace_minutes', 'late_fee_per_hour', 'late_daily_after_hours'] as $kunci) {
            $lama = (string) Setting::get($kunci);
            if ($lama !== (string) $data[$kunci]) {
                $perubahan[$kunci] = ['lama' => $lama, 'baru' => (string) $data[$kunci]];
            }
        }
        if ($perubahan) {
            ActivityLog::record('pengaturan.ubah', 'Mengubah pengaturan', null, $perubahan);
        }

        Setting::set('dp_percent', $data['dp_percent']);
        Setting::set('late_grace_minutes', $data['late_grace_minutes']);
        Setting::set('late_fee_per_hour', $data['late_fee_per_hour']);
        Setting::set('late_daily_after_hours', $data['late_daily_after_hours']);

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan berhasil disimpan.');
    }
}
