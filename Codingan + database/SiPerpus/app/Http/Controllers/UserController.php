<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\DetailTransaksi;
use App\Models\User;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $buku = Buku::sum("stok");
        $user = User::count();
        $totalPinjaman = DetailTransaksi::whereHas('transaksi', function ($query) {
            $query->where('status', 'dipinjam');
        })->count();

        // dd($buku, $user, $totalPinjaman);

        return view('login', compact('buku', 'user', 'totalPinjaman'));
    }

    public function verifikasi(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (Auth::attempt($credentials)) {
            // kalau berhasil
            return redirect('/dashboard')->with('success', 'Login berhasil');
        }

        // kalau gagal
        return back()->with('error', 'Email atau password salah');
    }

    public function dashboard()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            // Admin dashboard - show all data
            $Buku = Buku::sum('stok');
            $User = User::count();
            $totalPinjaman = DetailTransaksi::whereHas('transaksi', function ($query) {
                $query->where('status', 'dipinjam');
            })->count();
            $totalPengembalian = DetailTransaksi::whereHas('transaksi', function ($query) {
                $query->where('status', 'dikembalikan');
            })->count();

            // Get latest transactions with status 'dipinjam'
            $Transaksi = Transaksi::with('user', 'detailTransaksis.buku')
                ->where('status', 'dipinjam')
                ->orderBy('tanggal_pinjam', 'desc')
                ->limit(10)
                ->get();

            return view('dashboard', compact('Buku', 'User', 'totalPinjaman', 'totalPengembalian', 'Transaksi'));
        } else {
            // Anggota dashboard - show only their data
            $userTransactions = Transaksi::with('detailTransaksis.buku')
                ->where('user_id', $user->id)
                ->orderBy('tanggal_pinjam', 'desc')
                ->get();

            $bukuDipinjam = $userTransactions->where('status', 'dipinjam');
            $bukuDikembalikan = $userTransactions->where('status', 'dikembalikan');

            return view('dashboard', compact('bukuDipinjam', 'bukuDikembalikan'));
        }
    }

    public function logout()
    {
        Auth::logout();

        return redirect('/')->with('success', 'Logout berhasil');
    }
}
