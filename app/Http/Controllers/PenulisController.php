<?php

namespace App\Http\Controllers;

use App\Models\Penulis;
use Illuminate\Http\Request;

class PenulisController extends Controller
{
    public function index()
    {
        $penulis = Penulis::orderBy('nama')->paginate(10);
        return view('penulis.index', compact('penulis'));
    }

    public function create()
    {
        return view('penulis.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:penulis,nama',
            'bio' => 'nullable|string'
        ]);

        Penulis::create($data);

        // flash for SweetAlert
        session()->flash('success', 'Penulis berhasil ditambahkan.');
        return redirect()->route('penulis.index')->with('success', 'Data Berhasil');
    }

    public function edit(Penulis $penulis)
    {
        return view('penulis.edit', compact('penulis'));
    }

    public function update(Request $request, Penulis $penulis)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:penulis,nama,' . $penulis->id,
            'bio' => 'nullable|string'
        ]);

        $penulis->update($data);
        session()->flash('success', 'Penulis berhasil diubah.');
        return redirect()->route('penulis.index')->with('success', 'Data Berhasil diperbarui!');
    }

    public function destroy(Penulis $penulis)
    {
        $penulis->delete();
        session()->flash('success', 'Penulis berhasil dihapus.');
        return redirect()->route('penulis.index')->with('success', 'Data Berhasil dihapus!');
    }
}
