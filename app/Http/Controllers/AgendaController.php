<?php

namespace App\Http\Controllers;

use App\Models\Agenda;

class AgendaController extends Controller
{
    public function index()
    {
        $mendatang = Agenda::mendatang()->get();
        $lampau = Agenda::lampau()->paginate(9);

        return view('agenda.index', compact('mendatang', 'lampau'));
    }

    public function show($id)
    {
        $agenda = Agenda::findOrFail($id);

        return view('agenda.show', compact('agenda'));
    }
}
