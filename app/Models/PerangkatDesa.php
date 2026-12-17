<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class PerangkatDesa extends Model
{
    use HasFactory;

    // Kolom 'urutan' masih ada di database tetapi tidak lagi dipakai (urutan dibuat otomatis).
    protected $fillable = [
        'nama',
        'jabatan',
        'foto',
        'urutan',
    ];

    /**
     * Menyusun daftar perangkat menjadi struktur bertingkat berdasarkan kata pada kolom jabatan:
     * Kepala Desa -> Sekretaris Desa -> Kepala Urusan -> Kepala Seksi -> Kepala Dusun -> Lainnya.
     * Di dalam tiap kelompok urutan dibuat otomatis (lihat peringkat()), lalu menurut nama.
     *
     * @return array{kades: ?PerangkatDesa, sekdes: ?PerangkatDesa, kelompok: Collection}
     */
    public static function susun(Collection $semua): array
    {
        $cocok = fn (PerangkatDesa $p, string $pola): bool => (bool) preg_match($pola, mb_strtolower((string) $p->jabatan));

        $urut = $semua->sortBy(fn ($p) => mb_strtolower((string) $p->nama))->values();

        $kades = $urut->first(fn ($p) => $cocok($p, '/kepala\s+desa|\bkades\b/'));
        $sisa = $kades ? $urut->filter(fn ($p) => $p->id !== $kades->id)->values() : $urut;

        $sekdes = $sisa->first(fn ($p) => $cocok($p, '/sek(?:re|er)taris|\bsekdes\b/'));
        $sisa = $sekdes ? $sisa->filter(fn ($p) => $p->id !== $sekdes->id)->values() : $sisa;

        $aturan = [
            ['kunci' => 'kaur', 'judul' => 'Kepala Urusan', 'subjudul' => 'Unsur Sekretariat', 'pola' => '/\bkaur\b|kepala\s+urusan/'],
            ['kunci' => 'kasi', 'judul' => 'Kepala Seksi', 'subjudul' => 'Pelaksana Teknis', 'pola' => '/\bkasi\b|kepala\s+seksi/'],
            ['kunci' => 'dusun', 'judul' => 'Kepala Dusun', 'subjudul' => 'Pelaksana Kewilayahan', 'pola' => '/kepala\s+dusun|\bkasun\b|\bkadus\b|\bdusun\b/'],
        ];

        $kelompok = collect();
        foreach ($aturan as $a) {
            $anggota = $sisa->filter(fn ($p) => $cocok($p, $a['pola']))->values();
            $sisa = $sisa->reject(fn ($p) => $anggota->contains('id', $p->id))->values();
            if ($anggota->isNotEmpty()) {
                $anggota = $anggota
                    ->sortBy(fn ($p) => sprintf('%03d|%s', self::peringkat($a['kunci'], (string) $p->jabatan), mb_strtolower((string) $p->nama)))
                    ->values();
                $kelompok->push(['judul' => $a['judul'], 'subjudul' => $a['subjudul'], 'anggota' => $anggota]);
            }
        }

        if ($sisa->isNotEmpty()) {
            $kelompok->push(['judul' => 'Perangkat Lainnya', 'subjudul' => '', 'anggota' => $sisa->values()]);
        }

        return ['kades' => $kades, 'sekdes' => $sekdes, 'kelompok' => $kelompok];
    }

    /**
     * Daftar datar dengan urutan yang sama seperti bagan struktur (untuk tabel di halaman admin).
     */
    public static function urutanTampil(Collection $semua): Collection
    {
        $struktur = self::susun($semua);
        $hasil = collect();

        if ($struktur['kades']) {
            $hasil->push($struktur['kades']);
        }
        if ($struktur['sekdes']) {
            $hasil->push($struktur['sekdes']);
        }
        foreach ($struktur['kelompok'] as $g) {
            foreach ($g['anggota'] as $p) {
                $hasil->push($p);
            }
        }

        return $hasil;
    }

    /**
     * Peringkat otomatis di dalam kelompok (angka kecil tampil lebih dulu; 99 = tidak dikenali).
     * Kaur: Tata Usaha/Umum, Keuangan, Perencanaan. Kasi: Pemerintahan, Kesejahteraan, Pelayanan.
     * Kepala Dusun: mengikuti angka atau angka romawi pada jabatan (I, II, III ...).
     */
    private static function peringkat(string $kunci, string $jabatan): int
    {
        $j = mb_strtolower($jabatan);

        $daftar = [
            'kaur' => ['/tata\s+usaha|\bumum\b|\btu\b/', '/keuangan/', '/perencanaan/'],
            'kasi' => ['/pemerintahan/', '/kesejahteraan|\bkesra\b/', '/pelayanan/'],
        ];

        if (isset($daftar[$kunci])) {
            foreach ($daftar[$kunci] as $i => $pola) {
                if (preg_match($pola, $j)) {
                    return $i + 1;
                }
            }

            return 99;
        }

        if ($kunci === 'dusun') {
            if (preg_match('/\b(\d+)\b/', $j, $m)) {
                return (int) $m[1];
            }

            $romawi = ['i' => 1, 'ii' => 2, 'iii' => 3, 'iv' => 4, 'v' => 5, 'vi' => 6, 'vii' => 7, 'viii' => 8, 'ix' => 9, 'x' => 10];
            if (preg_match('/\b(viii|vii|vi|iii|ii|iv|ix|v|x|i)\b/', $j, $m)) {
                return $romawi[$m[1]];
            }
        }

        return 99;
    }
}
