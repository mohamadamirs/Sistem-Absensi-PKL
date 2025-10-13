<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Peserta;
use App\Models\Setting; // Import model Setting
use Illuminate\Http\Request;
use Carbon\Carbon;

class AbsensiScanController extends Controller
{
    /**
     * Mencatat absensi peserta dari hasil pindaian QR code.
     */
    public function recordAttendance(Request $request, Peserta $peserta)
    {
        // --- KEAMANAN PENTING: Validasi Tanda Tangan URL ---
        // Jika URL tidak memiliki tanda tangan yang valid, tolak akses.
        if (! $request->hasValidSignature()) {
            return view('absensi.scan_result', ['status' => 'error', 'message' => 'QR Code tidak valid atau sudah kedaluwarsa.']);
        }

        // --- Logika Absensi (Sama seperti AbsensiController milik peserta) ---
        $absensiStartTime = Setting::where('key', 'absensi_start_time')->value('value');
        $absensiEndTime = Setting::where('key', 'absensi_end_time')->value('value');

        $jamMulaiAbsen = $absensiStartTime ? Carbon::parse($absensiStartTime) : Carbon::parse('07:00');
        $jamSelesaiAbsen = $absensiEndTime ? Carbon::parse($absensiEndTime) : Carbon::parse('10:00');

        if (!now()->between($jamMulaiAbsen, $jamSelesaiAbsen)) {
            return view('absensi.scan_result', ['status' => 'error', 'message' => 'Absensi tidak dapat dilakukan di luar jam yang ditentukan (' . $jamMulaiAbsen->format('H:i') . ' - ' . $jamSelesaiAbsen->format('H:i') . ').']);
        }

        $sudahAbsen = Absensi::where('peserta_id', $peserta->id)
                             ->whereDate('tanggal', today())
                             ->exists();

        if ($sudahAbsen) {
            return view('absensi.scan_result', ['status' => 'info', 'message' => 'Anda sudah melakukan absensi untuk hari ini.']);
        }

        Absensi::create([
            'peserta_id' => $peserta->id,
            'tanggal' => now(),
            'status' => 'Hadir',
        ]);

        return view('absensi.scan_result', ['status' => 'success', 'message' => 'Absensi untuk ' . $peserta->nama . ' berhasil dicatat pada pukul ' . now()->format('H:i') . '.']);
    }

    /**
     * Mencatat absensi banyak peserta dari hasil pindaian QR code massal.
     */
    public function recordMassAttendance(Request $request)
    {
        // --- KEAMANAN PENTING: Validasi Tanda Tangan URL ---
        if (! $request->hasValidSignature()) {
            return view('absensi.scan_result', ['status' => 'error', 'message' => 'QR Code tidak valid atau sudah kedaluwarsa.']);
        }

        $pesertaIds = explode(',', $request->peserta_ids);
        $messages = [];
        $absensiBerhasil = 0;

        $absensiStartTime = Setting::where('key', 'absensi_start_time')->value('value');
        $absensiEndTime = Setting::where('key', 'absensi_end_time')->value('value');

        $jamMulaiAbsen = $absensiStartTime ? Carbon::parse($absensiStartTime) : Carbon::parse('07:00');
        $jamSelesaiAbsen = $absensiEndTime ? Carbon::parse($absensiEndTime) : Carbon::parse('10:00');

        if (!now()->between($jamMulaiAbsen, $jamSelesaiAbsen)) {
            return view('absensi.scan_result', ['status' => 'error', 'message' => 'Absensi tidak dapat dilakukan di luar jam yang ditentukan (' . $jamMulaiAbsen->format('H:i') . ' - ' . $jamSelesaiAbsen->format('H:i') . ').']);
        }

        foreach ($pesertaIds as $pesertaId) {
            $peserta = Peserta::find($pesertaId);

            if (!$peserta) {
                $messages[] = "Peserta dengan ID {$pesertaId} tidak ditemukan.";
                continue;
            }

            $sudahAbsen = Absensi::where('peserta_id', $peserta->id)
                                 ->whereDate('tanggal', today())
                                 ->exists();

            if ($sudahAbsen) {
                $messages[] = "Peserta {$peserta->nama} sudah melakukan absensi hari ini.";
                continue;
            }

            Absensi::create([
                'peserta_id' => $peserta->id,
                'tanggal' => now(),
                'status' => 'Hadir',
            ]);
            $messages[] = "Absensi untuk {$peserta->nama} berhasil dicatat.";
            $absensiBerhasil++;
        }

        $status = $absensiBerhasil > 0 ? 'success' : 'info';
        if ($absensiBerhasil == 0 && count($messages) > 0) {
            $status = 'error'; // Jika tidak ada yang berhasil dan ada pesan error
        }

        return view('absensi.scan_result', [
            'status' => $status,
            'message' => implode('<br>', $messages),
            'absensiBerhasil' => $absensiBerhasil,
            'totalPeserta' => count($pesertaIds)
        ]);
    }
}