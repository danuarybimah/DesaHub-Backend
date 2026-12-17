<?php

namespace App\Http\Controllers;

use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

/**
 * Pengaduan anonim. Formulir dan cek status berupa pop-up di beranda,
 * sehingga semua aksi di sini mengarahkan kembali ke beranda.
 */
class PengaduanController extends Controller
{
    /** Alamat lama /pengaduan: buka pop-up di beranda. */
    public function create()
    {
        return redirect()->route('home')->with('buka', 'pengaduan');
    }

    public function store(Request $request)
    {
        // Jebakan untuk bot: kolom "website" disembunyikan dari manusia. Jika terisi, abaikan diam-diam.
        if ($request->filled('website')) {
            return redirect()->route('home');
        }

        $data = $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Pengaduan::KATEGORI))],
            'judul' => 'required|string|max:150',
            'isi' => 'required|string|min:20|max:2000',
            'lokasi' => 'nullable|string|max:150',
        ], [
            'isi.min' => 'Isi laporan minimal 20 karakter agar petugas dapat memahaminya.',
        ]);

        $pengaduan = Pengaduan::create($data + [
            'kode' => Pengaduan::buatKode(),
            'status' => 'Diterima',
        ]);

        // Kode hanya ditampilkan sekali (flash). Identitas pelapor tidak disimpan.
        return redirect()->route('home')->with('kode', $pengaduan->kode);
    }

    public function status(Request $request)
    {
        $kode = strtoupper(substr(trim((string) $request->query('kode', '')), 0, 30));

        if ($kode === '') {
            return redirect()->route('home')->with('buka', 'pengaduan-status');
        }

        $pengaduan = Pengaduan::where('kode', $kode)->first();

        return redirect()->route('home')->with('status_pengaduan', $pengaduan ? [
            'ditemukan' => true,
            'kode' => $pengaduan->kode,
            'judul' => $pengaduan->judul,
            'kategori' => $pengaduan->label_kategori,
            'status' => $pengaduan->status,
            'tanggal' => $pengaduan->created_at->format('d M Y'),
            'tanggapan' => $pengaduan->tanggapan,
        ] : [
            'ditemukan' => false,
            'kode' => $kode,
        ]);
    }
}
