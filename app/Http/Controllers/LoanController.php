<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use Illuminate\Http\Request;

class LoanController extends Controller
{
    public function index()
    {
        // Auto-update overdue loans
        Loan::where('status', 'dipinjam')
            ->where('due_date', '<', today())
            ->update(['status' => 'terlambat']);

        $status = request('status', '');
        $q = request('q', '');
        $period = request('period', '');
        
        $loans = Loan::with(['member', 'bookCopy.book'])
            ->when($status, fn($query) => $query->where('status', $status))
            ->when($q, fn($query) => $query->where(function($query) use ($q) {
                $query->where('loan_code', 'like', "%{$q}%")
                      ->orWhereHas('member', function($memberQuery) use ($q) {
                          $memberQuery->where('name', 'like', "%{$q}%")
                                     ->orWhere('npm', 'like', "%{$q}%");
                      })
                      ->orWhereHas('bookCopy.book', function($bookQuery) use ($q) {
                          $bookQuery->where('title', 'like', "%{$q}%")
                                   ->orWhere('author', 'like', "%{$q}%");
                      });
            }))
            ->when($period === 'today', fn($query) => $query->whereDate('loan_date', today()))
            ->when($period === 'week', fn($query) => $query->where('loan_date', '>=', today()->subDays(7)))
            ->when($period === 'month', fn($query) => $query->where('loan_date', '>=', today()->subDays(30)))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        // Check if we're accessing from circulation route
        if (request()->routeIs('circulation.*')) {
            return view('circulation.index', compact('loans', 'status', 'q', 'period'));
        }
        
        return view('loans.index', compact('loans', 'status'));
    }

    public function create()
    {
        $members = Member::where('is_active', true)->orderBy('name')->get();
        $books   = Book::with('availableCopies')->has('availableCopies')->orderBy('title')->get();

        return view('loans.create', compact('members', 'books'));
    }

    public function store(Request $r)
    {
        $r->validate([
            'member_id'    => 'required|exists:members,id',
            'book_copy_id' => 'required|exists:book_copies,id',
        ]);

        $member = Member::findOrFail($r->member_id);
        if (!$member->canBorrow()) {
            return back()->withErrors([
                'member_id' => 'Anggota tidak dapat meminjam. Pastikan anggota aktif, keanggotaan belum kadaluarsa, belum memiliki 2 pinjaman aktif, dan tidak ada denda belum dibayar.',
            ])->withInput();
        }

        $copy = BookCopy::findOrFail($r->book_copy_id);
        if (!$copy->isAvailable()) {
            return back()->withErrors([
                'book_copy_id' => 'Eksemplar buku tidak tersedia.',
            ])->withInput();
        }

        $loan = Loan::create([
            'loan_code'    => Loan::generateCode(),
            'member_id'    => $member->id,
            'book_copy_id' => $copy->id,
            'user_id'      => auth()->id(),
            'loan_date'    => today(),
            'due_date'     => today()->addDays(7),
            'status'       => 'dipinjam',
        ]);

        $copy->status = 'dipinjam';
        $copy->save();

        session()->flash('success', 'Peminjaman berhasil dicatat.');
        return redirect()->route('loans.show', $loan);
    }

    public function show(Loan $loan)
    {
        $loan->load(['member', 'bookCopy.book', 'admin', 'fine']);
        return view('loans.show', compact('loan'));
    }

    public function extend(Request $r, Loan $loan)
    {
        if (!$loan->canExtend()) {
            return back()->with('error', 'Peminjaman tidak dapat diperpanjang (sudah terlambat atau sudah dikembalikan).');
        }

        $loan->due_date = $loan->due_date->addDays(7);
        $loan->extension_count++;
        $loan->save();

        session()->flash('success', 'Peminjaman diperpanjang, jatuh tempo: ' . $loan->due_date->format('d/m/Y'));
        return redirect()->route('loans.show', $loan);
    }

    public function return(Request $r, Loan $loan)
    {
        if ($loan->status === 'dikembalikan') {
            return back()->with('error', 'Buku sudah dikembalikan sebelumnya.');
        }

        $loan->return_date = today();
        $loan->status      = 'dikembalikan';
        $loan->save();

        $loan->bookCopy->status = 'tersedia';
        $loan->bookCopy->save();

        $lateDays = $loan->late_days;
        if ($lateDays > 0 && !$loan->fine()->exists()) {
            Fine::create([
                'loan_id'      => $loan->id,
                'late_days'    => $lateDays,
                'fine_per_day' => 500,
                'total_fine'   => $loan->total_fine,
                'status'       => 'belum_bayar',
            ]);
        }

        $msg = $lateDays > 0
            ? 'Buku dikembalikan. Denda: Rp ' . number_format($lateDays * 500, 0, ',', '.')
            : 'Buku berhasil dikembalikan.';

        session()->flash('success', $msg);
        return redirect()->route('loans.show', $loan);
    }
}
