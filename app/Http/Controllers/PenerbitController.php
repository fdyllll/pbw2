<?php

namespace App\Http\Controllers;

use App\Models\Penerbit;
use Illuminate\Http\Request;

class PenerbitController extends Controller
{
    public function index()
    {
        $penerbits = Penerbit::orderBy('nama')->paginate(10);
        return view('penerbit.index', compact('penerbits'));
    }

    public function create()
    {
        return view('penerbit.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:penerbits,nama',
            'alamat' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
        ]);

        Penerbit::create($data);
        session()->flash('success', 'Penerbit berhasil ditambahkan.');
        return redirect()->route('penerbit.index')->with('success', 'Data Berhasil');
    }

    public function edit(Penerbit $penerbit)
    {
        return view('penerbit.edit', compact('penerbit'));
    }

    public function update(Request $request, Penerbit $penerbit)
    {
        $data = $request->validate([
            'nama' => 'required|string|max:255|unique:penerbits,nama,' . $penerbit->id,
            'alamat' => 'nullable|string|max:255',
            'website' => 'nullable|string|max:255',
        ]);

        $penerbit->update($data);
        session()->flash('success', 'Penerbit berhasil diubah.');
        return redirect()->route('penerbit.index')->with('success', 'Data Berhasil diperbarui');
    }

    public function destroy(Penerbit $penerbit)
    {
        $penerbit->delete();
        session()->flash('success', 'Penerbit berhasil dihapus.');
        return redirect()->route('penerbit.index')->with('success', 'Data Berhasil dihapus!');
    }
}
