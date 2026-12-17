<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Direktori;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class DirektoriController extends Controller
{
    private function aturan(): array
    {
        return [
            'nama' => 'required|string|max:255',
            'kategori' => ['required', Rule::in(array_keys(Direktori::KATEGORI))],
            'deskripsi' => 'nullable|string|max:5000',
            'alamat' => 'nullable|string|max:255',
            'jam_operasional' => 'nullable|string|max:150',
            'kontak' => 'nullable|string|max:100',
            'tautan_peta' => 'nullable|url:http,https|max:500',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'hapus_foto' => 'nullable|boolean',
        ];
    }

    public function index()
    {
        $daftar = Direktori::orderBy('kategori')->orderBy('nama')->get();

        return view('admin.direktori.index', compact('daftar'));
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());
        unset($data['foto'], $data['hapus_foto']);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('direktori', 'public');
        }

        Direktori::create($data);

        return redirect()->route('admin.direktori.index')->with('success', 'Data direktori berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $direktori = Direktori::findOrFail($id);

        return view('admin.direktori.edit', compact('direktori'));
    }

    public function update(Request $request, $id)
    {
        $direktori = Direktori::findOrFail($id);

        $data = $request->validate($this->aturan());
        unset($data['foto'], $data['hapus_foto']);

        if ($request->hasFile('foto')) {
            if ($direktori->foto) {
                Storage::disk('public')->delete($direktori->foto);
            }
            $data['foto'] = $request->file('foto')->store('direktori', 'public');
        } elseif ($request->boolean('hapus_foto') && $direktori->foto) {
            Storage::disk('public')->delete($direktori->foto);
            $data['foto'] = null;
        }

        $direktori->update($data);

        return redirect()->route('admin.direktori.index')->with('success', 'Data direktori berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $direktori = Direktori::findOrFail($id);

        if ($direktori->foto) {
            Storage::disk('public')->delete($direktori->foto);
        }
        $direktori->delete();

        return redirect()->route('admin.direktori.index')->with('success', 'Data direktori berhasil dihapus!');
    }
}
