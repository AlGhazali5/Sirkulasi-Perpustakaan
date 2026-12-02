<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\Member;
use App\Models\Fine;
use App\Models\Category;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'month');
        $type = $request->input('type', 'summary');
        
        // Calculate date range based on period
        $endDate = today();
        $startDate = match($period) {
            'week' => $endDate->copy()->subDays(7),
            'month' => $endDate->copy()->subDays(30),
            'quarter' => $endDate->copy()->subDays(90),
            'year' => $endDate->copy()->subDays(365),
            default => $endDate->copy()->subDays(30),
        };
        
        // Generate report data based on type
        $reportData = match($type) {
            'loans' => $this->getLoansReport($startDate, $endDate),
            'fines' => $this->getFinesReport($startDate, $endDate),
            'members' => $this->getMembersReport(),
            'books' => $this->getBooksReport(),
            default => $this->getSummaryReport($startDate, $endDate),
        };
        
        return view('reports.index', array_merge($reportData, [
            'period' => $period,
            'type' => $type,
            'startDate' => $startDate,
            'endDate' => $endDate,
        ]));
    }
    
    private function getSummaryReport($startDate, $endDate)
    {
        return [
            'title' => 'Laporan Ringkasan Perpustakaan',
            'totalBooks' => Book::count(),
            'totalMembers' => Member::where('is_active', true)->count(),
            'totalLoans' => Loan::whereBetween('loan_date', [$startDate, $endDate])->count(),
            'totalReturns' => Loan::where('status', 'dikembalikan')
                ->whereBetween('return_date', [$startDate, $endDate])
                ->count(),
            'totalFines' => Fine::whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_fine'),
            'paidFines' => Fine::where('status', 'lunas')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_fine'),
            'unpaidFines' => Fine::where('status', 'belum_bayar')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->sum('total_fine'),
            'mostBorrowedBooks' => Book::withCount(['loans' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('loan_date', [$startDate, $endDate]);
            }])->orderBy('loans_count', 'desc')->take(5)->get(),
            'mostActiveMembers' => Member::withCount(['loans' => function($query) use ($startDate, $endDate) {
                $query->whereBetween('loan_date', [$startDate, $endDate]);
            }])->orderBy('loans_count', 'desc')->take(5)->get(),
        ];
    }
    
    private function getLoansReport($startDate, $endDate)
    {
        $loans = Loan::with(['member', 'bookCopy.book'])
            ->whereBetween('loan_date', [$startDate, $endDate])
            ->orderBy('loan_date', 'desc')
            ->get();
            
        $dailyStats = Loan::selectRaw('DATE(loan_date) as date, COUNT(*) as count, 
            SUM(CASE WHEN status = "dikembalikan" THEN 1 ELSE 0 END) as returned_count')
            ->whereBetween('loan_date', [$startDate, $endDate])
            ->groupBy('date')
            ->orderBy('date')
            ->get();
            
        return [
            'title' => 'Laporan Peminjaman',
            'loans' => $loans,
            'dailyStats' => $dailyStats,
            'totalLoans' => $loans->count(),
            'activeLoans' => $loans->whereIn('status', ['dipinjam', 'terlambat'])->count(),
            'returnedLoans' => $loans->where('status', 'dikembalikan')->count(),
            'overdueLoans' => $loans->where('status', 'terlambat')->count(),
        ];
    }
    
    private function getFinesReport($startDate, $endDate)
    {
        $fines = Fine::with(['loan.member', 'loan.bookCopy.book'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->get();
            
        return [
            'title' => 'Laporan Denda',
            'fines' => $fines,
            'totalFines' => $fines->count(),
            'totalAmount' => $fines->sum('total_fine'),
            'paidAmount' => $fines->where('status', 'lunas')->sum('total_fine'),
            'unpaidAmount' => $fines->where('status', 'belum_bayar')->sum('total_fine'),
            'paidCount' => $fines->where('status', 'lunas')->count(),
            'unpaidCount' => $fines->where('status', 'belum_bayar')->count(),
        ];
    }
    
    private function getMembersReport()
    {
        $members = Member::withCount(['loans', 'activeLoans'])
            ->orderBy('created_at', 'desc')
            ->get();
            
        $programStats = Member::selectRaw('program_studi, COUNT(*) as count, 
            SUM(CASE WHEN is_active = 1 THEN 1 ELSE 0 END) as active_count')
            ->groupBy('program_studi')
            ->get();
            
        return [
            'title' => 'Laporan Anggota',
            'members' => $members,
            'programStats' => $programStats,
            'totalMembers' => $members->count(),
            'activeMembers' => $members->where('is_active', true)->count(),
            'expiredMembers' => $members->where('is_active', false)->count(),
            'avgLoansPerMember' => $members->avg('loans_count') ?? 0,
        ];
    }
    
    private function getBooksReport()
    {
        $books = Book::with(['category', 'copies'])
            ->withCount(['loans', 'availableCopies'])
            ->orderBy('loans_count', 'desc')
            ->get();
            
        $categoryStats = Category::withCount('books')->get();
        
        return [
            'title' => 'Laporan Koleksi Buku',
            'books' => $books,
            'categoryStats' => $categoryStats,
            'totalBooks' => $books->count(),
            'totalCopies' => \App\Models\BookCopy::count(),
            'availableCopies' => \App\Models\BookCopy::where('status', 'tersedia')->count(),
            'borrowedCopies' => \App\Models\BookCopy::where('status', 'dipinjam')->count(),
            'mostBorrowedBook' => $books->sortByDesc('loans_count')->first(),
        ];
    }
    
    public function generatePDF(Request $request)
    {
        // This is a placeholder for PDF generation functionality
        // In a real application, you would use a library like DomPDF or mPDF
        
        return redirect()->back()->with('info', 'Fitur ekspor PDF akan segera tersedia.');
    }
}