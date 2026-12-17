<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Direktori potensi desa: satu daftar untuk UMKM dan Wisata (dibedakan dengan kolom kategori).
 */
class Direktori extends Model
{
    use HasFactory;

    protected $table = 'direktoris';

    public const KATEGORI = [
        'umkm' => 'UMKM',
        'wisata' => 'Wisata',
    ];

    protected $fillable = [
        'nama',
        'kategori',
        'deskripsi',
        'alamat',
        'jam_operasional',
        'kontak',
        'tautan_peta',
        'foto',
    ];

    /** Menyaring berdasarkan kategori; nilai yang tidak dikenal diabaikan (menampilkan semua). */
    public function scopeKategori(Builder $query, ?string $kategori): Builder
    {
        if ($kategori && isset(self::KATEGORI[$kategori])) {
            $query->where('kategori', $kategori);
        }

        return $query;
    }

    public function getLabelKategoriAttribute(): string
    {
        return self::KATEGORI[$this->kategori] ?? ucfirst((string) $this->kategori);
    }
}
