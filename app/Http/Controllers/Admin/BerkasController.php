<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrasiKependudukan;
use App\Models\PerizinanUsaha;
use App\Models\SuratKeteranganDesa;
use Illuminate\Support\Facades\Storage;

/**
 * Menampilkan berkas unggahan warga hanya kepada admin yang sudah login.
 * Berkas disimpan di disk privat (storage/app/private), bukan di folder publik.
 */
class BerkasController extends Controller
{
    private const MODEL = [
        'kependudukan' => AdministrasiKependudukan::class,
        'surat-keterangan' => SuratKeteranganDesa::class,
        'perizinan-usaha' => PerizinanUsaha::class,
    ];

    public function show(string $jenis, int $id)
    {
        abort_unless(isset(self::MODEL[$jenis]), 404);

        $model = self::MODEL[$jenis];
        $data = $model::findOrFail($id);
        abort_unless($data->file_path, 404);

        // Berkas baru ada di disk 'local' (privat). Berkas lama (sebelum perbaikan)
        // mungkin masih di disk 'public' sampai dipindahkan dengan: php artisan berkas:pindahkan-ke-privat
        foreach (['local', 'public'] as $disk) {
            if (Storage::disk($disk)->exists($data->file_path)) {
                return Storage::disk($disk)->response(
                    $data->file_path,
                    $data->file_name,
                    ['X-Content-Type-Options' => 'nosniff']
                );
            }
        }

        abort(404);
    }
}
