<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use App\Models\Penulis;
use App\Models\Penerbit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BukuController extends Controller
{
    /**
     * Tampilkan daftar semua buku.
     */
    public function index()
    {
        $bukus = Buku::with(['category', 'penulis', 'penerbit'])->get();
        return view('buku.index', compact('bukus'));
    }

    /**
     * Form tambah buku baru.
     */
    public function create()
    {
        $categories = Category::all();
        $penulis = Penulis::all();
        $penerbit = Penerbit::all();
        return view('buku.create', compact('categories', 'penulis', 'penerbit'));
    }

    /**
     * Simpan buku baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'penulis_id' => 'required|exists:penulis,id',
            'penerbit_id' => 'required|exists:penerbits,id',
            'sampul' => 'required|image|file|max:2048',
        ]);

        if ($request->file('sampul')) {
            $validatedData['sampul'] = $request->file('sampul')->store('sampul-buku');
        }

        Buku::create($validatedData);
        return redirect('/buku')->with('success', 'Buku berhasil ditambahkan!');
    }

    /**
     * Form edit buku.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $categories = Category::all();
        $penulis = Penulis::all();
        $penerbit = Penerbit::all();

        return view('buku.update', compact('buku', 'categories', 'penulis', 'penerbit'));
    }

    /**
     * Update data buku yang ada.
     */
    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'penulis_id' => 'required|exists:penulis,id',
            'penerbit_id' => 'required|exists:penerbits,id',
            'sampul' => 'image|file|max:2048',
        ]);

        if ($request->file('sampul')) {
            if ($request->sampulLama) {
                Storage::delete($request->sampulLama);
            }
            $validatedData['sampul'] = $request->file('sampul')->store('sampul-buku');
        }

        Buku::where('id', $id)->update($validatedData);
        return redirect('/buku')->with('success', 'Data buku berhasil diperbarui!');
    }

    /**
     * Hapus buku dari database.
     */
    public function destroy(Buku $buku)
    {
        if ($buku->sampul) {
            Storage::delete($buku->sampul);
        }

        Buku::destroy($buku->id);
        return redirect('/buku')->with('success', 'Buku berhasil dihapus!');
    }
}
