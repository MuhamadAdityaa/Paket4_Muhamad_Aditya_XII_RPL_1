<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\{
    User,
    Buku,
    DetailTransaksi
};
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user', 'detailTransaksis.buku');

        // Role-based filtering
        if (Auth::user()->role === 'anggota') {
            $query->where('user_id', Auth::id());
        }

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                if (Auth::user()->role === 'admin') {
                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
                }
                $q->orWhereHas('detailTransaksis.buku', function ($bukuQuery) use ($search) {
                    $bukuQuery->where('judul', 'like', '%' . $search . '%');
                });
            });
        }

        // Sorting functionality
        $sort = $request->query('sort');
        if ($sort === 'Terlama') {
            $query->orderBy('tanggal_pinjam', 'desc');
        } else {
            $query->orderBy('tanggal_pinjam', 'asc');
        }

        $Transaksi = $query->paginate(10)->appends($request->query());

        return view('transaksi.index', compact('Transaksi'));

    }

    public function create()
    {
        $books = Buku::where('stok', '>', 0)->get();

        if (Auth::user()->role === 'admin') {
            $users = User::orderBy('name')->get();
            return view('transaksi.create', compact('users', 'books'));
        } else {
            // Anggota hanya bisa pinjam untuk diri sendiri
            return view('transaksi.create', compact('books'));
        }
    }

    public function store(Request $request)
    {
        if (Auth::user()->role === 'admin') {
            $validatedData = $request->validate([
                'buku_id' => 'required|array|min:1',
                'buku_id.*' => 'required|integer|exists:bukus,id',
                'jumlah' => 'required|array|min:1',
                'jumlah.*' => 'required|integer|min:1',
                'tanggal_pinjam' => 'required|date',
            ]);
            $user_id = Auth::id();
        } else {
            $validatedData = $request->validate([
                'buku_id' => 'required|array|min:1',
                'buku_id.*' => 'required|integer|exists:bukus,id',
                'jumlah' => 'required|array|min:1',
                'jumlah.*' => 'required|integer|min:1',
                'tanggal_pinjam' => 'required|date',
            ]);
            $user_id = Auth::id();
        }

        // Validasi stok untuk semua buku
        foreach ($validatedData['buku_id'] as $index => $bukuId) {
            $book = Buku::find($bukuId);
            $jumlah = $validatedData['jumlah'][$index];

            if (!$book || $jumlah > $book->stok) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Jumlah buku yang dipinjam melebihi stok yang tersedia.');
            }
        }

        // Buat transaksi
        $transaksi = Transaksi::create([
            'user_id' => $user_id,
            'tanggal_pinjam' => $validatedData['tanggal_pinjam'],
            'status' => 'dipinjam',
        ]);

        // Buat detail transaksi dan kurangi stok untuk setiap buku
        foreach ($validatedData['buku_id'] as $index => $bukuId) {
            $jumlah = $validatedData['jumlah'][$index];

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'buku_id' => $bukuId,
                'jumlah' => $jumlah,
            ]);

            Buku::where('id', $bukuId)->decrement('stok', $jumlah);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil ditambahkan');
    }

    public function edit($id)
    {
        $transaksi = Transaksi::with('detailTransaksis.buku')->findOrFail($id);

        // Check if user can access this transaction
        if (Auth::user()->role === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $books = Buku::all();

        return view('transaksi.edit', compact('transaksi', 'books'));
    }

    public function update(Request $request, $id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Check if user can access this transaction
        if (Auth::user()->role === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $validatedData = $request->validate([
            'tanggal_pinjam' => 'required|date',
            'tanggal_kembali' => 'nullable|date|after_or_equal:tanggal_pinjam',
            'buku_id' => 'required|array|min:1',
            'buku_id.*' => 'required|integer|exists:bukus,id',
            'jumlah' => 'required|array|min:1',
            'jumlah.*' => 'required|integer|min:1',
        ]);

        $transaksi = Transaksi::with('detailTransaksis')->findOrFail($id);

        // Tentukan status berdasarkan tanggal_kembali
        $status = $validatedData['tanggal_kembali'] ? 'dikembalikan' : 'dipinjam';

        // Update transaksi
        $transaksi->update([
            'tanggal_pinjam' => $validatedData['tanggal_pinjam'],
            'tanggal_kembali' => $validatedData['tanggal_kembali'],
            'status' => $status,
        ]);

        // Kembalikan semua stok lama
        foreach ($transaksi->detailTransaksis as $detail) {
            Buku::where('id', $detail->buku_id)->increment('stok', $detail->jumlah);
        }

        // Validasi stok untuk semua buku baru
        foreach ($validatedData['buku_id'] as $index => $bukuId) {
            $book = Buku::find($bukuId);
            $jumlah = $validatedData['jumlah'][$index];

            if (!$book || $jumlah > $book->stok) {
                return redirect()
                    ->back()
                    ->withInput()
                    ->with('error', 'Jumlah buku yang dipinjam melebihi stok yang tersedia.');
            }
        }

        // Hapus detail transaksi lama
        $transaksi->detailTransaksis()->delete();

        // Buat detail transaksi baru dan kurangi stok
        foreach ($validatedData['buku_id'] as $index => $bukuId) {
            $jumlah = $validatedData['jumlah'][$index];

            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'buku_id' => $bukuId,
                'jumlah' => $jumlah,
            ]);

            Buku::where('id', $bukuId)->decrement('stok', $jumlah);
        }

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Check if user can access this transaction
        if (Auth::user()->role === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $transaksi = Transaksi::with('detailTransaksis')->findOrFail($id);

        // Jika status masih dipinjam, kembalikan stok buku
        if ($transaksi->status === 'dipinjam') {
            foreach ($transaksi->detailTransaksis as $detail) {
                Buku::where('id', $detail->buku_id)->increment('stok', $detail->jumlah);
            }
        }

        $transaksi->delete();

        return redirect()->route('transaksi.index')->with('success', 'Transaksi berhasil dihapus');
    }

    public function detail($id)
    {
        $transaksi = Transaksi::with('user', 'detailTransaksis.buku')->findOrFail($id);

        // Check if user can access this transaction
        if (Auth::user()->role === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('transaksi.detail', compact('transaksi'));
    }

    public function kembalikan($id)
    {
        $transaksi = Transaksi::findOrFail($id);

        // Check if user can access this transaction
        if (Auth::user()->role === 'anggota' && $transaksi->user_id !== Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        $transaksi = Transaksi::with('detailTransaksis')->findOrFail($id);

        if ($transaksi->status === 'dikembalikan') {
            return redirect()->route('transaksi.index')->with('error', 'Transaksi sudah dikembalikan.');
        }

        // Update status dan tanggal kembali
        $transaksi->update([
            'status' => 'dikembalikan',
            'tanggal_kembali' => now(),
        ]);

        // Increment stok untuk setiap buku di detail
        foreach ($transaksi->detailTransaksis as $detail) {
            Buku::where('id', $detail->buku_id)->increment('stok', $detail->jumlah);
        }

        return redirect()->route('transaksi.index')->with('success', 'Buku berhasil dikembalikan.');
    }
}
