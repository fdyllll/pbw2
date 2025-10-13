<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Category;
use App\Http\Requests\StoreBukuRequest;
use App\Http\Requests\UpdateBukuRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;


class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $bukus = Buku::with('category')->get();
        return view('buku/index', compact('bukus'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('buku.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreBukuRequest $request)
    {
        $ValidatedData = $request->validate(rules: [
            'judul'   => 'required',
            'category_id'=> 'required',
            'sampul'  => 'required|image|file|max:2048', 
            'penulis_id' => 'nullable|exists:penulis,id',
            'penerbit_id' => 'nullable|exists:penerbits,id',

        ]);
        
        if ($request->file('sampul')) {
            $ValidatedData['sampul'] = $request->file('sampul')->store('/sampul-buku');
        }
          Buku::create($ValidatedData);
          return redirect('/buku');

    }

    /**
     * Display the specified resource.
     */
    public function show(Buku $buku)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $categories = Category::all();
        return view('buku/update', compact('buku', 'categories'));

        if ($request->file('sampul')) {
            if ($request->sampulLama) {
                Storage::delete($request->sampulLama);
            }
            $ValidatedData['sampul'] = $request->file('sampul')->store('/sampul-buku');
        }

        Buku::where('id', $id)->update($ValidatedData);
        return redirect('/buku')->with('success', 'Data Berhasil diperbarui!');
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateBukuRequest $request, $id)
    {
        $ValidatedData = $request->validate([
            'judul'   => 'required',
    
            'kategori'=> 'required',
            'sampul'  => 'image|file|max:2048',
            'penulis_id' => 'nullable|exists:penulis,id',
            'penerbit_id' => 'nullable|exists:penerbits,id',

        ]);

        if ($request->file('sampul')) {
            if ($request->sampulLama) {
                Storage::delete($request->sampulLama);
            }
            $ValidatedData['sampul'] = $request->file('sampul')->store('/sampul-buku');
        }
        Buku::where('id', $id)->update($ValidatedData);
        return redirect('/buku');
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Buku $buku)
    {
        $test = DB::table('bukus')->select('sampul')
        ->where('id', $buku->id)
        ->get();

        if ($test[0]->sampul) {
            Storage::delete($test[0]->sampul);
        }
        Buku::destroy($buku->id);
        return redirect('/buku');
        //
    }
}
