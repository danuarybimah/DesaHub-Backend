<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdministrasiKependudukan;
use App\Models\PerizinanUsaha;
use App\Models\SuratKeteranganDesa;

class DashboardController extends Controller
{
    public function index()
    {
        $models = [
            AdministrasiKependudukan::class,
            SuratKeteranganDesa::class,
            PerizinanUsaha::class,
        ];

        $total = 0;
        $menunggu = 0;
        $selesai = 0;

        foreach ($models as $model) {
            $total += $model::count();
            $menunggu += $model::where('status', 'Menunggu Verifikasi')->count();
            $selesai += $model::where('status', 'Selesai')->count();
        }

        return view('admin.dashboard', compact('total', 'menunggu', 'selesai'));
    }
}
