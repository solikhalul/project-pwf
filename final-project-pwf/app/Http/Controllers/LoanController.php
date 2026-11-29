<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['member', 'user', 'details.book'])
            ->latest()
            ->paginate(10);

        return view('loans.index', compact('loans'));
    }

    public function create()
    {
        $members = Member::orderBy('nama')->get();
        $books = Book::where('stok', '>', 0)
            ->orderBy('judul')
            ->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'books' => 'required|array|min:1',
            'books.*.book_id' => 'required|exists:books,id',
            'books.*.jumlah' => 'required|integer|min:1',
        ]);

        // Gabungkan jumlah jika buku yang sama dipilih lebih dari sekali
        $jumlahBuku = [];

        foreach ($validated['books'] as $item) {
            $bookId = $item['book_id'];

            if (!isset($jumlahBuku[$bookId])) {
                $jumlahBuku[$bookId] = 0;
            }

            $jumlahBuku[$bookId] += $item['jumlah'];
        }

        DB::transaction(function () use ($validated, $jumlahBuku) {

            $daftarBuku = [];

            // Periksa stok semua buku sebelum membuat transaksi
            foreach ($jumlahBuku as $bookId => $jumlah) {
                $book = Book::where('id', $bookId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($book->stok < $jumlah) {
                    throw ValidationException::withMessages([
                        'books' => 'Stok buku "' . $book->judul .
                            '" tidak mencukupi. Stok tersedia: ' . $book->stok .
                            ', jumlah diminta: ' . $jumlah . '.',
                    ]);
                }

                $daftarBuku[$bookId] = $book;
            }

            $loan = Loan::create([
                'kode_peminjaman' => 'PJM-' . date('YmdHis') . '-' . random_int(100, 999),
                'member_id' => $validated['member_id'],
                'user_id' => auth()->id(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                'status' => 'dipinjam',
            ]);

            // Simpan detail dan kurangi stok
            foreach ($jumlahBuku as $bookId => $jumlah) {
                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $bookId,
                    'jumlah' => $jumlah,
                    'status_pengembalian' => 'belum dikembalikan',
                ]);

                $daftarBuku[$bookId]->decrement('stok', $jumlah);
            }
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil disimpan dan stok buku diperbarui.');
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'user', 'details.book']);

        return view('loans.show', compact('loan'));
    }

    public function returnBook(Loan $loan, LoanDetail $detail)
    {
        if ($detail->loan_id != $loan->id) {
            abort(404);
        }

        if ($detail->status_pengembalian === 'dikembalikan') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        DB::transaction(function () use ($loan, $detail) {
            $book = Book::where('id', $detail->book_id)
                ->lockForUpdate()
                ->firstOrFail();

            $book->increment('stok', $detail->jumlah);

            $detail->update([
                'status_pengembalian' => 'dikembalikan',
            ]);

            $belumDikembalikan = $loan->details()
                ->where('status_pengembalian', 'belum dikembalikan')
                ->exists();

            if (!$belumDikembalikan) {
                $loan->update([
                    'status' => 'dikembalikan',
                    'tanggal_kembali' => now()->toDateString(),
                ]);
            }
        });

        return back()->with(
            'success',
            'Buku berhasil dikembalikan dan stok telah diperbarui.'
        );
    }
}
