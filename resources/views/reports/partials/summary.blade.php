<div class="space-y-6">
    <!-- Summary Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Buku</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalBooks) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i data-lucide="book" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Anggota Aktif</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalMembers) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-emerald-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Peminjaman</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalLoans) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="arrow-up-circle" class="w-5 h-5 text-blue-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Denda</p>
                    <p class="text-2xl font-bold text-text-primary">Rp {{ number_format($totalFines, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-amber-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Loans Stats -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-text-primary">Statistik Peminjaman</h3>
                <i data-lucide="trending-up" class="w-5 h-5 text-primary"></i>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Pengembalian</span>
                    <span class="font-semibold text-text-primary">{{ number_format($totalReturns) }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Denda Lunas</span>
                    <span class="font-semibold text-emerald-600">Rp {{ number_format($paidFines, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Denda Belum Bayar</span>
                    <span class="font-semibold text-amber-600">Rp {{ number_format($unpaidFines, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
        
        <!-- Top Books -->
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-text-primary">Buku Terpopuler</h3>
                <i data-lucide="award" class="w-5 h-5 text-primary"></i>
            </div>
            <div class="space-y-3">
                @foreach($mostBorrowedBooks as $book)
                <div class="flex items-center justify-between p-3 rounded-lg hover:bg-primary-lighter transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                            <i data-lucide="book-open" class="w-4 h-4 text-primary"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="font-medium text-text-primary truncate">{{ $book->title }}</p>
                            <p class="text-xs text-text-muted">{{ $book->author }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="font-semibold text-text-primary">{{ $book->loans_count }}x</span>
                        <p class="text-xs text-text-muted">dipinjam</p>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Active Members -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Anggota Paling Aktif</h3>
            <i data-lucide="user-check" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Program Studi</th>
                        <th>Total Pinjaman</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mostActiveMembers as $member)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $member->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $member->npm }}</td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ $member->program_studi }}
                            </span>
                        </td>
                        <td class="text-text-primary font-semibold">{{ $member->loans_count }}</td>
                        <td>
                            @if($member->is_active)
                            <span class="badge badge-success">Aktif</span>
                            @else
                            <span class="badge badge-danger">Tidak Aktif</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>