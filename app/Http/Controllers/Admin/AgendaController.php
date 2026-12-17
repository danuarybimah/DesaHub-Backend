<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Agenda;
use Illuminate\Http\Request;

class AgendaController extends Controller
{
    private function aturan(): array
    {
        return [
            'judul' => 'required|string|max:255',
            'deskripsi' => 'nullable|string|max:5000',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'waktu' => 'nullable|string|max:100',
            'lokasi' => 'nullable|string|max:255',
        ];
    }

    public function index()
    {
        $agenda = Agenda::orderByDesc('tanggal_mulai')->get();

        return view('admin.agenda.index', compact('agenda'));
    }

    public function store(Request $request)
    {
        Agenda::create($request->validate($this->aturan()));

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $agenda = Agenda::findOrFail($id);

        return view('admin.agenda.edit', compact('agenda'));
    }

    public function update(Request $request, $id)
    {
        $agenda = Agenda::findOrFail($id);
        $agenda->update($request->validate($this->aturan()));

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Agenda::findOrFail($id)->delete();

        return redirect()->route('admin.agenda.index')->with('success', 'Agenda berhasil dihapus!');
    }
}
