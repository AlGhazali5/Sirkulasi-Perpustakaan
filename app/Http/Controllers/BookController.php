<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $q = $request->input('q');
        $category = $request->input('category');
        $availability = $request->input('availability');

        $books = Book::with('category')
            ->withCount('copies')
            ->withCount(['copies as available_copies_count' => fn($q2) => $q2->where('status', 'tersedia')])
            ->when($q, function ($query) use ($q) {
                $query->where('title', 'like', "%{$q}%")
                      ->orWhere('author', 'like', "%{$q}%")
                      ->orWhere('isbn', 'like', "%{$q}%");
            })
            ->when($category, function ($query) use ($category) {
                $query->where('category_id', $category);
            })
            ->when($availability === 'available', function ($query) {
                $query->whereHas('copies', function ($q2) {
                    $q2->where('status', 'tersedia');
                });
            })
            ->when($availability === 'unavailable', function ($query) {
                $query->whereDoesntHave('copies', function ($q2) {
                    $q2->where('status', 'tersedia');
                });
            })
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('name')->get();

        return view('books.index', compact('books', 'q', 'categories', 'category', 'availability'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('books.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'          => 'required|max:255',
            'isbn'           => 'nullable|unique:books,isbn',
            'author'         => 'required|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'nullable',
            'published_year' => 'nullable|digits:4',
            'publisher'      => 'nullable|max:255',
        ]);

        $book = Book::create($validated);

        session()->flash('success', 'Buku berhasil ditambahkan.');

        return redirect()->route('books.show', $book);
    }

    public function show(Book $book)
    {
        $book->load(['category', 'copies']);

        return view('books.show', compact('book'));
    }

    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('books.edit', compact('book', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'title'          => 'required|max:255',
            'isbn'           => 'nullable|unique:books,isbn,' . $book->id,
            'author'         => 'required|max:255',
            'category_id'    => 'required|exists:categories,id',
            'description'    => 'nullable',
            'published_year' => 'nullable|digits:4',
            'publisher'      => 'nullable|max:255',
        ]);

        $book->update($validated);

        session()->flash('success', 'Buku berhasil diperbarui.');

        return redirect()->route('books.show', $book);
    }

    public function destroy(Book $book)
    {
        $activeCopies = $book->copies()->whereIn('status', ['dipinjam'])->count();

        if ($activeCopies > 0) {
            return redirect()->back()->with('error', 'Buku masih memiliki eksemplar yang sedang dipinjam dan tidak dapat dihapus.');
        }

        $book->delete();

        session()->flash('success', 'Buku berhasil dihapus.');

        return redirect()->route('books.index');
    }
}
