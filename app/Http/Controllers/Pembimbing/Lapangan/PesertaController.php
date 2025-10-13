<?php

namespace App\Http\Controllers\Pembimbing\Lapangan;

use App\Http\Controllers\Controller;
use App\Models\Message; // Import model Message
use App\Models\Peserta; // Import model Peserta
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\ValidationException; // Import ValidationException
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class PesertaController extends Controller
{
    /**
     * Menampilkan daftar lengkap peserta yang dibimbing.
     */
    public function index()
    {
        // Perubahan di sini: menggunakan relasi pembimbingKominfo
        $pembimbing = Auth::user()->pembimbingKominfo;
        $pesertaBimbingan = $pembimbing->peserta()->with('user')->paginate(15);
        
        // Arahkan ke view yang benar
        return view('pembimbing.lapangan.peserta.index', compact('pesertaBimbingan'));
    }

    /**
     * Menghasilkan gambar QR code untuk absensi seorang peserta yang dibimbing.
     */
    public function generateQrCode(Peserta $peserta)
    {
        $pembimbing = Auth::user()->pembimbingKominfo;

        // Pastikan peserta ini memang dibimbing oleh pembimbing yang sedang login
        if (!$pembimbing || $peserta->pembimbing_kominfo_id !== $pembimbing->id) {
            abort(403, 'Anda tidak memiliki akses untuk membuat QR code absensi peserta ini.');
        }

        // URL yang aman dan berbatas waktu
        $signedUrl = URL::temporarySignedRoute(
            'absensi.scan',
            now()->addMinutes(1), // QR code berlaku selama 1 menit
            ['peserta' => $peserta->id]
        );

        // Logika untuk membuat QR code dengan Bacon/Bacon-QR-Code
        $renderer = new ImageRenderer(
            new RendererStyle(250), // Ukuran QR Code dalam piksel
            new SvgImageBackEnd()
        );
        $writer = new Writer($renderer);
        $qrCode = $writer->writeString($signedUrl);

        // Encode QR code sebagai base64 untuk ditampilkan di view
        $qrCodeBase64 = 'data:image/svg+xml;base64,' . base64_encode($qrCode);

        // Redirect kembali ke halaman index dengan data QR code
        return redirect()->route('pembimbing.lapangan.peserta.index')
                         ->with('qrCodeBase64', $qrCodeBase64)
                         ->with('pesertaNama', $peserta->nama);
    }
    /**
     * Mengirim pesan ke peserta yang dibimbing.
     */
    public function sendMessage(Request $request, Peserta $peserta)
    {
        $pembimbing = Auth::user()->pembimbingKominfo;

        // Pastikan peserta ini memang dibimbing oleh pembimbing yang sedang login
        if (!$pembimbing || $peserta->pembimbing_kominfo_id !== $pembimbing->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengirim pesan ke peserta ini.');
        }

        try {
            $request->validate([
                'message' => 'required|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        Message::create([
            'sender_id' => $pembimbing->id,
            'sender_type' => get_class($pembimbing),
            'receiver_id' => $peserta->id,
            'receiver_type' => get_class($peserta),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }

    /**
     * Menampilkan riwayat pesan dengan seorang peserta.
     */
    public function showMessages(Peserta $peserta)
    {
        $pembimbing = Auth::user()->pembimbingKominfo;

        // Pastikan peserta ini memang dibimbing oleh pembimbing yang sedang login
        if (!$pembimbing || $peserta->pembimbing_kominfo_id !== $pembimbing->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat pesan peserta ini.');
        }

        // Ambil pesan yang dikirim atau diterima oleh pembimbing ini dengan peserta ini
        $messages = Message::where(function ($query) use ($pembimbing, $peserta) {
            $query->where('sender_id', $pembimbing->id)
                  ->where('sender_type', get_class($pembimbing))
                  ->where('receiver_id', $peserta->id)
                  ->where('receiver_type', get_class($peserta));
        })->orWhere(function ($query) use ($pembimbing, $peserta) {
            $query->where('sender_id', $peserta->id)
                  ->where('sender_type', get_class($peserta))
                  ->where('receiver_id', $pembimbing->id)
                  ->where('receiver_type', get_class($pembimbing));
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10); // Batasi 10 pesan per halaman

        return view('pembimbing.lapangan.peserta.messages', compact('peserta', 'messages'));
    }
}