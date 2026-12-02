<?php

namespace App\Http\Controllers;

use App\Models\Fine;
use Illuminate\Http\Request;

class FineController extends Controller
{
    public function index()
    {
        $status = request('status', 'belum_bayar');

        $fines = Fine::with(['loan.member', 'loan.bookCopy.book'])
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('fines.index', compact('fines', 'status'));
    }

    public function show(Fine $fine)
    {
        $fine->load(['loan.member', 'loan.bookCopy.book', 'paidByAdmin']);

        return view('fines.show', compact('fine'));
    }

    public function markPaid(Request $request, Fine $fine)
    {
        if ($fine->isPaid()) {
            return back()->with('error', 'Denda sudah dibayar sebelumnya.');
        }

        $fine->status  = 'sudah_bayar';
        $fine->paid_at = today();
        $fine->paid_by = auth()->id();
        $fine->save();

        session()->flash('success', 'Denda berhasil ditandai lunas.');

        return redirect()->route('fines.show', $fine);
    }
}
