<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Walas;
use App\Models\Guru;

class WalasController extends Controller
{
    public function index()
    {
        $walas = Walas::with('guru')->get();
        return view('walas.index', compact('walas'));
    }

    public function create()
    {
        $guru = Guru::all();
        return view('walas.create', compact('guru'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'jenjang' => 'required',
            'namakelas' => 'required',
            'tahunajaran' => 'required',
            'idguru' => 'required|exists:dataguru,idguru',
        ]);

        Walas::create($request->all());

        return redirect()->route('walas.index')->with('success', 'Walas berhasil ditambahkan');
    }

    public function edit($idwalas)
    {
        $walas = Walas::findOrFail($idwalas);
        $guru = Guru::all();
        return view('walas.edit', compact('walas', 'guru'));
    }

    public function update(Request $request, $idwalas)
    {
        $request->validate([
            'jenjang' => 'required',
            'namakelas' => 'required',
            'tahunajaran' => 'required',
            'idguru' => 'required|exists:dataguru,idguru',
        ]);

        $walas = Walas::findOrFail($idwalas);
        $walas->update($request->all());

        return redirect()->route('walas.index')->with('success', 'Walas berhasil diupdate');
    }

    public function destroy($idwalas)
    {
        $walas = Walas::findOrFail($idwalas);
        $walas->delete();

        return redirect()->route('walas.index')->with('success', 'Walas berhasil dihapus');
    }
}