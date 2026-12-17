<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PengaduanController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $daftar = Pengaduan::query()
            ->when($status && in_array($status, Pengaduan::STATUS, true), fn ($q) => $q->where('status', $status))
            ->latest()
            ->get();

        $jumlah = Pengaduan::selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        return view('admin.pengaduan.index', compact('daftar', 'status', 'jumlah'));
    }

    public function show($id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        return view('admin.pengaduan.show', compact('pengaduan'));
    }

    public function update(Request $request, $id)
    {
        $pengaduan = Pengaduan::findOrFail($id);

        $data = $request->validate([
            'status' => ['required', Rule::in(Pengaduan::STATUS)],
            'tanggapan' => 'nullable|string|max:2000',
        ]);

        $pengaduan->update($data);

        return redirect()->route('admin.pengaduan.show', $pengaduan->id)->with('success', 'Pengaduan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Pengaduan::findOrFail($id)->delete();

        return redirect()->route('admin.pengaduan.index')->with('success', 'Pengaduan berhasil dihapus!');
    }
}
