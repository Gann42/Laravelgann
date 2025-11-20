<?php

namespace App\Http\Controllers;

use App\Models\Konten;

class KontenController extends Controller
{
    public function landing()
    {
        $konten = Konten::all();
        return view('landing', compact('konten'));
    }

    public function detil($id)
    {
        $datakonten = Konten::findOrFail($id);
        return view('detil', compact('datakonten'));
    }
}