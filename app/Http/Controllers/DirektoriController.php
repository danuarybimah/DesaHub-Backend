<?php

namespace App\Http\Controllers;

use App\Models\Direktori;
use Illuminate\Http\Request;

class DirektoriController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->query('kategori');
        $cari = trim((string) $request->query('q', ''));

        $data = Direktori::query()
            ->kategori($kategori)
            ->when($cari !== '', fn ($q) => $q->where('nama', 'like', '%' . $cari . '%'))
            ->orderBy('nama')
            ->paginate(12)
            ->withQueryString();

        $jumlah = Direktori::selectRaw('kategori, COUNT(*) as total')
            ->groupBy('kategori')
            ->pluck('total', 'kategori');

        return view('direktori.index', compact('data', 'kategori', 'cari', 'jumlah'));
    }

    public function show($id)
    {
        $direktori = Direktori::findOrFail($id);

        return view('direktori.show', compact('direktori'));
    }
}
