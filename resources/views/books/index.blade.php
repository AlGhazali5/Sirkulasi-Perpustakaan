@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Data Buku')
@section('page-subtitle', 'Manajemen koleksi buku perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Koleksi Buku</h2>
            <p class="text-text-secondary">Kelola data buku dan stok eksemplar</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('books.create') }}" class="btn-primary flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Tambah Buku
            </a>
            
            <a href="{{ route('book-copies.index') }}" class="btn-secondary flex items-center gap-2">
                <i data-lucide="books" class="w-4 h-4"></i>
                Kelola Stok
            </a>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('books.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Pencarian</label>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-muted"></i>
                        <input type="text" name="q" value="{{ $q }}" placeholder="Judul, penulis, ISBN..."
                               class="input-field pl-10">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Kategori</label>
                    <select name="category" class="input-field">
                        <option value="">Semua Kategori</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                            {{ $category->name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Status</label>
                    <select name="availability" class="input-field">
                        <option value="">Semua Status</option>
                        <option value="available" {{ request('availability') == 'available' ? 'selected' : '' }}>
                            Tersedia
                        </option>
                        <option value="unavailable" {{ request('availability') == 'unavailable' ? 'selected' : '' }}>
                            Tidak Tersedia
                        </option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">&nbsp;</label>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary flex-1 flex items-center justify-center gap-2">
                            <i data-lucide="search" class="w-4 h-4"></i>
                            Cari
                        </button>
                        
                        @if(request()->hasAny(['q', 'category', 'availability']))
                        <a href="{{ route('books.index') }}" class="px-4 py-3 border border-primary-light/30 rounded-lg hover:bg-primary-lighter transition-colors flex items-center gap-2">
                            <i data-lucide="x" class="w-4 h-4"></i>
                            Reset
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Stats Summary -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                <i data-lucide="book-open" class="w-6 h-6 text-primary"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Total Judul</p>
                <p class="text-2xl font-bold text-text-primary">{{ $books->total() }}</p>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Tersedia</p>
                <p class="text-2xl font-bold text-text-primary">
                    {{ \App\Models\BookCopy::where('status', 'tersedia')->count() }}
                </p>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Dipinjam</p>
                <p class="text-2xl font-bold text-text-primary">
                    {{ \App\Models\BookCopy::where('status', 'dipinjam')->count() }}
                </p>
            </div>
        </div>
    </div>

    <!-- Books Table -->
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Eksemplar</th>
                        <th>Status</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($books as $book)
                    <tr>
                        <td>{{ $books->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="book" class="w-5 h-5 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $book->title }}</p>
                                    <p class="text-xs text-text-muted">{{ $book->isbn ?? 'Tidak ada ISBN' }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $book->author }}</td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>
                        </td>
                        <td>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2 text-sm">
                                    <span class="text-text-primary">Total: {{ $book->total_copies }}</span>
                                </div>
                                <div class="flex items-center gap-2 text-xs text-text-muted">
                                    <i data-lucide="check-circle" class="w-3 h-3 text-emerald-600"></i>
                                    <span>Tersedia: {{ $book->available_copies_count }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($book->available_copies_count > 0)
                            <span class="badge badge-success">
                                Tersedia
                            </span>
                            @else
                            <span class="badge badge-danger">
                                Habis
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('books.show', $book) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <a href="{{ route('books.edit', $book) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <a href="{{ route('book-copies.create', ['book' => $book->id]) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Tambah Eksemplar">
                                    <i data-lucide="book-plus" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <button onclick="showConfirm('Hapus buku {{ $book->title }}? Tindakan ini tidak dapat dibatalkan.', () => {
                                    showLoading();
                                    fetch('{{ route('books.destroy', $book) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        }
                                    }).then(response => {
                                        if (response.ok) {
                                            showToast('Buku berhasil dihapus', 'success');
                                            setTimeout(() => location.reload(), 1500);
                                        } else {
                                            showToast('Gagal menghapus buku', 'error');
                                            hideLoading();
                                        }
                                    });
                                })" class="p-2 rounded-lg hover:bg-red-50 transition-colors" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4 text-red-500"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="py-12 text-center">
                                <div class="w-16 h-16 mx-auto bg-primary-lighter rounded-full flex items-center justify-center mb-4">
                                    <i data-lucide="book-open" class="w-8 h-8 text-primary"></i>
                                </div>
                                <p class="text-text-secondary font-medium mb-2">Belum ada data buku</p>
                                <p class="text-text-muted text-sm mb-4">
                                    @if($q)
                                        Tidak ada buku yang sesuai pencarian "<strong>{{ $q }}</strong>".
                                    @else
                                        Mulai dengan menambahkan buku baru.
                                    @endif
                                </p>
                                <a href="{{ route('books.create') }}" class="btn-primary inline-flex items-center gap-2">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    Tambah Buku Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($books->hasPages())
        <div class="border-t border-primary-light/10 px-6 py-4">
            {{ $books->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Real-time search debounce
    let searchTimeout;
    const searchInput = document.querySelector('input[name="q"]');
    const categorySelect = document.querySelector('select[name="category"]');
    const availabilitySelect = document.querySelector('select[name="availability"]');
    
    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.querySelector('form[method="GET"]').submit();
        }, 500);
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', performSearch);
    }
    
    if (categorySelect) {
        categorySelect.addEventListener('change', performSearch);
    }
    
    if (availabilitySelect) {
        availabilitySelect.addEventListener('change', performSearch);
    }
</script>
@endsection