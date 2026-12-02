<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookCopy;
use Illuminate\Http\Request;

class BookCopyController extends Controller
{
    public function index()
    {
        $bookCopies = BookCopy::with(['book', 'activeLoan'])
            ->latest()
            ->paginate(20);

        return view('book-copies.index', compact('bookCopies'));
    }

    public function create(Book $book)
    {
        return view('book-copies.create', compact('book'));
    }

    public function store(Request $request, Book $book)
    {
        $request->validate([
            'copy_code' => 'required|unique:book_copies,copy_code',
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'    => 'required|in:tersedia,dipinjam,rusak',
        ]);

        BookCopy::create([
            'book_id'   => $book->id,
            'copy_code' => $request->copy_code,
            'condition' => $request->condition,
            'status'    => $request->status,
        ]);

        session()->flash('success', 'Eksemplar buku berhasil ditambahkan.');

        return redirect()->route('books.show', $book);
    }

    public function edit(BookCopy $bookCopy)
    {
        $bookCopy->load('book');

        return view('book-copies.edit', compact('bookCopy'));
    }

    public function update(Request $request, BookCopy $bookCopy)
    {
        $request->validate([
            'copy_code' => 'required|unique:book_copies,copy_code,' . $bookCopy->id,
            'condition' => 'required|in:baik,rusak_ringan,rusak_berat',
            'status'    => 'required|in:tersedia,dipinjam,rusak',
        ]);

        // Prevent changing status to 'tersedia' if copy has an active loan
        if ($request->status !== $bookCopy->status
            && $request->status === 'tersedia'
            && $bookCopy->activeLoan()->exists()
        ) {
            return redirect()->back()
                ->with('error', 'Eksemplar masih memiliki peminjaman aktif. Status tidak dapat diubah ke tersedia.')
                ->withInput();
        }

        $bookCopy->update([
            'copy_code' => $request->copy_code,
            'condition' => $request->condition,
            'status'    => $request->status,
        ]);

        session()->flash('success', 'Eksemplar buku berhasil diperbarui.');

        return redirect()->route('books.show', $bookCopy->book_id);
    }

    public function destroy(BookCopy $bookCopy)
    {
        if ($bookCopy->activeLoan()->exists()) {
            return redirect()->back()->with('error', 'Eksemplar masih dalam peminjaman aktif dan tidak dapat dihapus.');
        }

        $bookId = $bookCopy->book_id;
        $bookCopy->delete();

        session()->flash('success', 'Eksemplar buku berhasil dihapus.');

        return redirect()->route('books.show', $bookId);
    }
}
