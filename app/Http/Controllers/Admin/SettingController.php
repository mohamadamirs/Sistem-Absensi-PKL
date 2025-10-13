<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;

class SettingController extends Controller
{
    public function index()
    {
        return view('admin.settings.index');
    }

    public function editAbsensi()
    {
        $settings = Setting::whereIn('key', ['absensi_start_time', 'absensi_end_time'])->pluck('value', 'key')->toArray();
        return view('admin.settings.absensi', compact('settings'));
    }

    public function updateAbsensi(Request $request)
    {
        $rules = [
            'absensi_start_time' => 'nullable|date_format:H:i',
            'absensi_end_time' => 'nullable|date_format:H:i|after:absensi_start_time',
        ];

        $messages = [
            'absensi_end_time.after' => 'Waktu selesai absensi harus setelah waktu mulai absensi.',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $allowedSettings = ['absensi_start_time', 'absensi_end_time'];

        foreach ($allowedSettings as $key) {
            $value = $request->input($key);
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan Absensi berhasil diperbarui.');
    }

    public function editIzinCuti()
    {
        $settings = Setting::where('key', 'izin_cuti_deadline')->pluck('value', 'key')->toArray();
        return view('admin.settings.izin_cuti', compact('settings'));
    }

    public function updateIzinCuti(Request $request)
    {
        $rules = [
            'izin_cuti_deadline' => 'nullable|date_format:H:i',
        ];

        $messages = [];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $allowedSettings = ['izin_cuti_deadline'];

        foreach ($allowedSettings as $key) {
            $value = $request->input($key);
            Setting::updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }

        return redirect()->back()->with('success', 'Pengaturan Izin / Cuti berhasil diperbarui.');
    }
}
