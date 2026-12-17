<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Agenda extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal_mulai',
        'tanggal_selesai',
        'waktu',
        'lokasi',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
    ];

    /** Agenda yang akan datang atau sedang berlangsung (terdekat lebih dulu). */
    public function scopeMendatang(Builder $query): Builder
    {
        return $query
            ->whereRaw('COALESCE(tanggal_selesai, tanggal_mulai) >= ?', [today()->toDateString()])
            ->orderBy('tanggal_mulai');
    }

    /** Agenda yang sudah lewat (terbaru lebih dulu). */
    public function scopeLampau(Builder $query): Builder
    {
        return $query
            ->whereRaw('COALESCE(tanggal_selesai, tanggal_mulai) < ?', [today()->toDateString()])
            ->orderByDesc('tanggal_mulai');
    }

    /** Contoh: "Sabtu, 5 Desember 2026" atau "5 Desember 2026 s.d. 7 Desember 2026". */
    public function getRentangTanggalAttribute(): string
    {
        $mulai = $this->tanggal_mulai->copy()->locale('id');

        if (! $this->tanggal_selesai || $this->tanggal_selesai->isSameDay($this->tanggal_mulai)) {
            return $mulai->translatedFormat('l, j F Y');
        }

        $selesai = $this->tanggal_selesai->copy()->locale('id');

        return $mulai->translatedFormat('j F Y') . ' s.d. ' . $selesai->translatedFormat('j F Y');
    }

    /** "Akan datang", "Berlangsung", atau "Selesai". */
    public function getStatusAttribute(): string
    {
        $hariIni = today();
        $akhir = $this->tanggal_selesai ?? $this->tanggal_mulai;

        if ($akhir->lt($hariIni)) {
            return 'Selesai';
        }

        if ($this->tanggal_mulai->gt($hariIni)) {
            return 'Akan datang';
        }

        return 'Berlangsung';
    }
}
