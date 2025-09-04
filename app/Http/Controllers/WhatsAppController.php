<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Guru;

class WhatsAppController extends Controller
{
    public function showForm()
    {
        $gurus = Guru::orderBy('nama')->get();

        // Contoh template pesan, bisa kamu ganti
        $templates = [
            'halo' => 'Halo, ini pesan otomatis dari sekolah.',
            'ingatkan' => 'Mohon diingatkan untuk mengumpulkan tugas tepat waktu.',
        ];

        return view('whatsapp.form', compact('gurus', 'templates'));
    }

    public function sendMessage(Request $request)
    {
        $request->validate([
            'guru_id' => 'required|exists:gurus,id',
            'message' => 'required|string',
        ]);

        $guru = Guru::find($request->guru_id);
        $phone = $guru->no_hp;

        // Format nomor WA: pastikan sudah benar, contoh +628123456789
        $phone = preg_replace('/[^0-9]/', '', $phone); // hapus karakter bukan angka
        if (substr($phone, 0, 1) == '0') {
            $phone = '62' . substr($phone, 1);
        }
        $phone = '+'.$phone;

        $message = urlencode($request->message);

        // Buat URL WA
        $waUrl = "https://wa.me/{$phone}?text={$message}";

        // Redirect ke URL WA supaya user bisa kirim manual dari browser
        return redirect($waUrl);
    }
}
