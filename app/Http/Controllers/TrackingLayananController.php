<?php

namespace App\Http\Controllers;

use App\Models\AdministrasiKependudukan;
use App\Models\PerizinanUsaha;
use App\Models\SuratKeteranganDesa;
use Illuminate\Http\Request;

class TrackingLayananController extends Controller
{
    /**
     * Halaman pelacakan status permohonan.
     *
     * Demi privasi, pencarian HANYA dengan nomor registrasi yang persis sama
     * (tidak lagi berdasarkan NIK, nama, atau pencarian sebagian). Hasil yang
     * ditampilkan pun dibatasi: tanpa NIK, alamat, nomor HP, maupun berkas.
     */
    public function index(Request $request)
    {
        $request->validate([
            'keyword' => 'nullable|string|max:50',
        ]);

        $keyword = strtoupper(trim((string) $request->query('keyword', '')));
        $hasilKependudukan = collect();
        $hasilSurat = collect();
        $hasilUsaha = collect();

        if ($keyword !== '') {
            $hasilKependudukan = AdministrasiKependudukan::where('nomor_registrasi', $keyword)->get();
            $hasilSurat = SuratKeteranganDesa::where('nomor_registrasi', $keyword)->get();
            $hasilUsaha = PerizinanUsaha::where('nomor_registrasi', $keyword)->get();
        }

        $totalKependudukan = AdministrasiKependudukan::count();
        $totalSurat = SuratKeteranganDesa::count();
        $totalUsaha = PerizinanUsaha::count();

        return view('layanan.tracking', compact(
            'keyword',
            'hasilKependudukan',
            'hasilSurat',
            'hasilUsaha',
            'totalKependudukan',
            'totalSurat',
            'totalUsaha'
        ));
    }
}
