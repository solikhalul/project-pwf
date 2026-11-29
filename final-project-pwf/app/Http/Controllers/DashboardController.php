<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalBuku = Book::count();
        $totalAnggota = Member::count();
        $totalKategori = Category::count();
        $totalPeminjaman = Loan::count();

        $peminjamanAktif = Loan::where('status', 'dipinjam')->count();
        $peminjamanSelesai = Loan::where('status', 'dikembalikan')->count();

        $transaksiTerbaru = Loan::with(['member', 'user'])
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'user',
            'totalBuku',
            'totalAnggota',
            'totalKategori',
            'totalPeminjaman',
            'peminjamanAktif',
            'peminjamanSelesai',
            'transaksiTerbaru'
        ));
    }
}
