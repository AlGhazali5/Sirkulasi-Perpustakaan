<div class="space-y-6">
    <!-- Books Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Judul</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalBooks) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Eksemplar</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalCopies) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i data-lucide="books" class="w-5 h-5 text-emerald-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Tersedia</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($availableCopies) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Dipinjam</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($borrowedCopies) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="arrow-up-circle" class="w-5 h-5 text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Distribution -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Distribusi Kategori</h3>
            <i data-lucide="folder" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Kategori</th>
                        <th>Total Judul</th>
                        <th>Deskripsi</th>
                        <th>Persentase</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($categoryStats as $category)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="folder" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $category->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary font-semibold">{{ $category->books_count }}</td>
                        <td class="text-text-secondary text-sm">{{ Str::limit($category->description ?? 'Tidak ada deskripsi', 50) }}</td>
                        <td>
                            @if($totalBooks > 0)
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ number_format(($category->books_count / $totalBooks) * 100, 1) }}%
                            </span>
                            @else
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                0%
                            </span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Most Borrowed Books -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Buku Paling Sering Dipinjam</h3>
            <i data-lucide="award" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>ISBN</th>
                        <th>Eksemplar</th>
                        <th>Total Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($books->take(10) as $book)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="book" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-text-primary truncate">{{ $book->title }}</p>
                                    <p class="text-xs text-text-muted">Tahun: {{ $book->published_year }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $book->author }}</td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>
                        </td>
                        <td class="text-text-primary font-mono text-sm">{{ $book->isbn ?? '-' }}</td>
                        <td>
                            <div class="space-y-1">
                                <div class="text-sm text-text-primary">Total: {{ $book->copies_count ?? 0 }}</div>
                                <div class="text-xs text-emerald-600">Tersedia: {{ $book->available_copies_count ?? 0 }}</div>
                            </div>
                        </td>
                        <td class="font-semibold text-text-primary">{{ $book->loans_count }}</td>
                        <td>
                            @if($book->available_copies_count > 0)
                            <span class="badge badge-success">Tersedia</span>
                            @else
                            <span class="badge badge-danger">Habis</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($books->count() > 10)
        <div class="mt-4 text-center">
            <a href="{{ route('books.index') }}" class="text-primary hover:text-primary-dark font-medium flex items-center justify-center gap-2">
                <span>Lihat Semua Buku</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @endif
    </div>

    <!-- Most Popular Book -->
    @if($mostBorrowedBook)
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Buku Terpopuler</h3>
            <i data-lucide="star" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="p-6 bg-gradient-to-r from-primary-lighter to-primary-light/20 rounded-xl">
            <div class="flex flex-col lg:flex-row items-center lg:items-start gap-6">
                <div class="w-24 h-24 rounded-xl bg-primary/10 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="book-open" class="w-12 h-12 text-primary"></i>
                </div>
                <div class="flex-1 text-center lg:text-left">
                    <h4 class="text-2xl font-bold text-text-primary mb-2">{{ $mostBorrowedBook->title }}</h4>
                    <div class="flex flex-wrap gap-4 justify-center lg:justify-start mb-4">
                        <div class="flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4 text-text-muted"></i>
                            <span class="text-text-secondary">{{ $mostBorrowedBook->author }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="folder" class="w-4 h-4 text-text-muted"></i>
                            <span class="text-text-secondary">{{ $mostBorrowedBook->category->name ?? 'Umum' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <i data-lucide="hash" class="w-4 h-4 text-text-muted"></i>
                            <span class="text-text-secondary">{{ $mostBorrowedBook->isbn ?? 'Tidak ada ISBN' }}</span>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-6 justify-center lg:justify-start">
                        <div class="text-center">
                            <p class="text-sm text-text-secondary">Total Dipinjam</p>
                            <p class="text-3xl font-bold text-primary">{{ $mostBorrowedBook->loans_count }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-text-secondary">Eksemplar</p>
                            <p class="text-3xl font-bold text-emerald-600">{{ $mostBorrowedBook->copies_count ?? 0 }}</p>
                        </div>
                        <div class="text-center">
                            <p class="text-sm text-text-secondary">Tersedia</p>
                            <p class="text-3xl font-bold text-blue-600">{{ $mostBorrowedBook->available_copies_count ?? 0 }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>