<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::query();
        $search = $request->query('search');
        $sort = $request->query('sort');

        if ($search) {
            $query->where('judul', 'like', "%{$search}%");
        }

        if ($sort === 'az') {
            $query->orderBy('judul', 'asc');
        } elseif ($sort === 'stok') {
            $query->orderBy('stok', 'desc');
        } else {
            $query->orderBy('tahun_terbit', 'desc');
        }

        $Buku = $query->paginate(10)->withQueryString();

        return view('buku.index', compact('Buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        // Validasi data buku
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|date',
            'stok' => 'required|integer',
        ]);

        // Simpan data buku ke database
        Buku::create($validatedData);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        // Validasi data buku
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'penulis' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|date',
            'stok' => 'required|integer',
        ]);

        // Update data buku di database
        Buku::whereId($id)->update($validatedData);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        Buku::destroy($id);

        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus');
    }
}
