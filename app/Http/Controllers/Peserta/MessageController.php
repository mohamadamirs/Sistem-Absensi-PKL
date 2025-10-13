<?php

namespace App\Http\Controllers\Peserta;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Peserta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class MessageController extends Controller
{
    /**
     * Menampilkan daftar pesan yang diterima oleh peserta.
     */
    public function index()
    {
        $peserta = Auth::user()->peserta;

        if (!$peserta) {
            return redirect()->route('peserta.lengkapi-data.index')->with('error', 'Harap lengkapi data diri Anda terlebih dahulu.');
        }

        // Ambil semua pesan yang diterima oleh peserta, dengan pagination
        $messages = Message::where('receiver_id', $peserta->id)
                           ->where('receiver_type', get_class($peserta))
                           ->orderBy('created_at', 'desc')
                           ->paginate(10);

        return view('peserta.messages.index', compact('messages'));
    }

    /**
     * Menampilkan riwayat percakapan dengan pembimbing tertentu.
     */
    public function showConversation(Request $request, $pembimbingId, $pembimbingType)
    {
        $peserta = Auth::user()->peserta;

        if (!$peserta) {
            return redirect()->route('peserta.lengkapi-data.index')->with('error', 'Harap lengkapi data diri Anda terlebih dahulu.');
        }

        // Dapatkan instance pembimbing berdasarkan ID dan tipe
        $pembimbingModel = null;
        if ($pembimbingType === 'instansi') {
            $pembimbingModel = \App\Models\PembimbingInstansi::find($pembimbingId);
        } elseif ($pembimbingType === 'kominfo') {
            $pembimbingModel = \App\Models\PembimbingKominfo::find($pembimbingId);
        }

        if (!$pembimbingModel) {
            abort(404, 'Pembimbing tidak ditemukan.');
        }

        // Pastikan pembimbing ini memang pembimbing peserta yang sedang login
        if ($peserta->pembimbing_instansi_id !== $pembimbingModel->id && $peserta->pembimbing_kominfo_id !== $pembimbingModel->id) {
            abort(403, 'Anda tidak memiliki akses untuk melihat percakapan dengan pembimbing ini.');
        }

        // Ambil pesan yang dikirim atau diterima oleh peserta ini dengan pembimbing ini
        $messages = Message::where(function ($query) use ($peserta, $pembimbingModel) {
            $query->where('sender_id', $peserta->id)
                  ->where('sender_type', get_class($peserta))
                  ->where('receiver_id', $pembimbingModel->id)
                  ->where('receiver_type', get_class($pembimbingModel));
        })->orWhere(function ($query) use ($peserta, $pembimbingModel) {
            $query->where('sender_id', $pembimbingModel->id)
                  ->where('sender_type', get_class($pembimbingModel))
                  ->where('receiver_id', $peserta->id)
                  ->where('receiver_type', get_class($pembimbingModel));
        })
        ->orderBy('created_at', 'desc')
        ->paginate(10); // Batasi 10 pesan per halaman

        return view('peserta.messages.conversation', compact('peserta', 'pembimbingModel', 'messages'));
    }

    /**
     * Mengirim balasan pesan dari peserta ke pembimbing.
     */
    public function sendMessage(Request $request, $pembimbingId, $pembimbingType)
    {
        $peserta = Auth::user()->peserta;

        if (!$peserta) {
            return redirect()->route('peserta.lengkapi-data.index')->with('error', 'Harap lengkapi data diri Anda terlebih dahulu.');
        }

        // Dapatkan instance pembimbing berdasarkan ID dan tipe
        $pembimbingModel = null;
        if ($pembimbingType === 'instansi') {
            $pembimbingModel = \App\Models\PembimbingInstansi::find($pembimbingId);
        } elseif ($pembimbingType === 'kominfo') {
            $pembimbingModel = \App\Models\PembimbingKominfo::find($pembimbingId);
        }

        if (!$pembimbingModel) {
            abort(404, 'Pembimbing tidak ditemukan.');
        }

        // Pastikan pembimbing ini memang pembimbing peserta yang sedang login
        if ($peserta->pembimbing_instansi_id !== $pembimbingModel->id && $peserta->pembimbing_kominfo_id !== $pembimbingModel->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengirim pesan ke pembimbing ini.');
        }

        try {
            $request->validate([
                'message' => 'required|string|max:1000',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->withInput();
        }

        Message::create([
            'sender_id' => $peserta->id,
            'sender_type' => get_class($peserta),
            'receiver_id' => $pembimbingModel->id,
            'receiver_type' => get_class($pembimbingModel),
            'message' => $request->message,
        ]);

        return redirect()->back()->with('success', 'Pesan berhasil dikirim!');
    }
}
