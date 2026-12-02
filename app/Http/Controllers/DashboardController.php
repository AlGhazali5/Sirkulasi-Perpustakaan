<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Fine;
use App\Models\Loan;
use App\Models\Member;
use App\Models\BookCopy;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Auto-update overdue loans
        Loan::where('status', 'dipinjam')
            ->where('due_date', '<', today())
            ->update(['status' => 'terlambat']);

        $totalBooks   = Book::count();
        $totalMembers = Member::where('is_active', true)->count();
        $activeLoans  = Loan::whereIn('status', ['dipinjam', 'terlambat'])->count();
        $unpaidFines  = Fine::where('status', 'belum_bayar')->count();
        $unpaidFinesTotal = Fine::where('status', 'belum_bayar')->sum('total_fine');
        $availableCopies = BookCopy::where('status', 'tersedia')->count();
        $borrowedCopies = BookCopy::where('status', 'dipinjam')->count();

        $recentLoans = Loan::with(['member', 'bookCopy.book'])
            ->latest()
            ->take(5)
            ->get();

        $overdueLoans = Loan::with(['member', 'bookCopy.book'])
            ->where('status', 'terlambat')
            ->get();

        // Get popular books through subquery to avoid ONLY_FULL_GROUP_BY issue
        $popularBooks = Book::query()
            ->select('books.*')
            ->selectSub(function ($query) {
                $query->selectRaw('COUNT(*)')
                    ->from('loans')
                    ->join('book_copies', 'loans.book_copy_id', '=', 'book_copies.id')
                    ->whereColumn('book_copies.book_id', 'books.id')
                    ->whereNotNull('loans.return_date');
            }, 'loan_count')
            ->orderByDesc('loan_count')
            ->take(3)
            ->get();

        return view('dashboard.index', compact(
            'totalBooks',
            'totalMembers',
            'activeLoans',
            'unpaidFines',
            'unpaidFinesTotal',
            'availableCopies',
            'borrowedCopies',
            'recentLoans',
            'overdueLoans',
            'popularBooks'
        ));
    }
}