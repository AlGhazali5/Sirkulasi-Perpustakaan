@extends('layouts.app')

@section('title', 'Stok Buku')
@section('page-title', 'Stok Buku')
@section('page-subtitle', 'Kelola eksemplar buku fisik')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Stok Buku</h2>
            <p class="text-text-secondary">Kelola semua eksemplar buku fisik di perpustakaan</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('books.index') }}" class="btn-secondary flex items-center gap-2">
                <i data-lucide="arrow-left" class="w-4 h-4"></i>
                Kembali ke Data Buku
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                <i data-lucide="books" class="w-6 h-6 text-primary"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Total Eksemplar</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\BookCopy::count() }}</p>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Tersedia</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\BookCopy::where('status', 'tersedia')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="arrow-up-circle" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Dipinjam</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\BookCopy::where('status', 'dipinjam')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-red-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6 text-red-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Rusak</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\BookCopy::where('status', 'rusak')->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Book Copies Table -->
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Kode Eksemplar</th>
                        <th>Judul Buku</th>
                        <th>Kondisi</th>
                        <th>Status</th>
                        <th>Dipinjam Oleh</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookCopies as $copy)
                    <tr>
                        <td>{{ $bookCopies->firstItem() + $loop->index }}</td>
                        <td>
                            <span class="font-mono text-text-primary font-medium">{{ $copy->copy_code }}</span>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="book" class="w-5 h-5 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $copy->book->title ?? 'Buku tidak ditemukan' }}</p>
                                    <p class="text-xs text-text-muted">{{ $copy->book->author ?? '-' }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            @if($copy->condition === 'baik')
                            <span class="badge badge-success">
                                <i data-lucide="check" class="w-3 h-3 mr-1"></i>
                                Baik
                            </span>
                            @elseif($copy->condition === 'rusak_ringan')
                            <span class="badge badge-warning">
                                <i data-lucide="alert-circle" class="w-3 h-3 mr-1"></i>
                                Rusak Ringan
                            </span>
                            @else
                            <span class="badge badge-danger">
                                <i data-lucide="x-circle" class="w-3 h-3 mr-1"></i>
                                Rusak Berat
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($copy->status === 'tersedia')
                            <span class="badge badge-success">
                                Tersedia
                            </span>
                            @elseif($copy->status === 'dipinjam')
                            <span class="badge badge-info">
                                Dipinjam
                            </span>
                            @else
                            <span class="badge badge-danger">
                                Rusak
                            </span>
                            @endif
                        </td>
                        <td>
                            @if($copy->activeLoan)
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="user" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div>
                                    <p class="text-sm text-text-primary">{{ $copy->activeLoan->member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $copy->activeLoan->loan_code }}</p>
                                </div>
                            </div>
                            @else
                            <span class="text-text-muted text-sm">-</span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('books.show', $copy->book_id) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Lihat Buku">
                                    <i data-lucide="book-open" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <a href="{{ route('book-copies.edit', $copy) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <button onclick="showConfirm('Hapus eksemplar {{ $copy->copy_code }}? Tindakan ini tidak dapat dibatalkan.', () => {
                                    showLoading();
                                    fetch('{{ route('book-copies.destroy', $copy) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        }
                                    }).then(response => {
                                        if (response.ok) {
                                            showToast('Eksemplar berhasil dihapus', 'success');
                                            setTimeout(() => location.reload(), 1500);
                                        } else {
                                            showToast('Gagal menghapus eksemplar', 'error');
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
                                    <i data-lucide="books" class="w-8 h-8 text-primary"></i>
                                </div>
                                <p class="text-text-secondary font-medium mb-2">Belum ada data eksemplar</p>
                                <p class="text-text-muted text-sm mb-4">Mulai dengan menambahkan eksemplar baru melalui halaman Data Buku.</p>
                                <a href="{{ route('books.index') }}" class="btn-primary inline-flex items-center gap-2">
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    Ke Data Buku
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($bookCopies->hasPages())
        <div class="border-t border-primary-light/10 px-6 py-4">
            {{ $bookCopies->links() }}
        </div>
        @endif
    </div>
</div>
@endsection