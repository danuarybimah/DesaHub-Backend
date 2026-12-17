<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Pengaduan warga yang bersifat anonim. Pelapor memantau laporannya dengan kode laporan.
 */
class Pengaduan extends Model
{
    use HasFactory;

    protected $table = 'pengaduans';

    public const KATEGORI = [
        'infrastruktur' => 'Infrastruktur (jalan, jembatan, saluran)',
        'lingkungan' => 'Kebersihan dan Lingkungan',
        'keamanan' => 'Keamanan dan Ketertiban',
        'pelayanan' => 'Pelayanan Publik',
        'lainnya' => 'Lainnya',
    ];

    public const STATUS = ['Diterima', 'Diproses', 'Selesai', 'Ditolak'];

    protected $fillable = [
        'kode',
        'kategori',
        'judul',
        'isi',
        'lokasi',
        'status',
        'tanggapan',
    ];

    /** Membuat kode laporan acak yang sulit ditebak, contoh: ADU-K7M2P-9XQ4A. */
    public static function buatKode(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789'; // tanpa 0/O dan 1/I agar mudah dibaca

        do {
            $kode = 'ADU-';
            for ($i = 0; $i < 10; $i++) {
                if ($i === 5) {
                    $kode .= '-';
                }
                $kode .= $huruf[random_int(0, strlen($huruf) - 1)];
            }
        } while (static::where('kode', $kode)->exists());

        return $kode;
    }

    public function getLabelKategoriAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst((string) $this->kategori);
    }
}
