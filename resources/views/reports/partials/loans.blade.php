<div class="space-y-6">
    <!-- Loans Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Peminjaman</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalLoans) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i data-lucide="arrow-up-circle" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Selesai</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($returnedLoans) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-emerald-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Terlambat</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($overdueLoans) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-amber-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Sedang Dipinjam</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($activeLoans) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="book-open" class="w-5 h-5 text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Daily Stats -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Statistik Harian</h3>
            <i data-lucide="calendar" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Tanggal</th>
                        <th>Total Pinjam</th>
                        <th>Dikembalikan</th>
                        <th>Tingkat Pengembalian</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($dailyStats as $stat)
                    <tr>
                        <td class="text-text-primary">{{ \Carbon\Carbon::parse($stat->date)->format('d M Y') }}</td>
                        <td class="font-semibold text-text-primary">{{ $stat->count }}</td>
                        <td>{{ $stat->returned_count }}</td>
                        <td>
                            @if($stat->count > 0)
                            <span class="px-3 py-1 rounded-full text-xs font-medium 
                                {{ ($stat->returned_count / $stat->count) >= 0.8 ? 'bg-emerald-100 text-emerald-800' : 
                                   ($stat->returned_count / $stat->count) >= 0.5 ? 'bg-amber-100 text-amber-800' : 
                                   'bg-red-100 text-red-800' }}">
                                {{ number_format(($stat->returned_count / $stat->count) * 100, 1) }}%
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

    <!-- Recent Loans -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Transaksi Peminjaman Terbaru</h3>
            <i data-lucide="list" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($loans->take(10) as $loan)
                    <tr>
                        <td>
                            <span class="font-mono text-sm bg-primary-lighter px-2 py-1 rounded text-primary">
                                {{ $loan->loan_code }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="user" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $loan->member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $loan->member->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="book" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-text-primary truncate">{{ $loan->bookCopy->book->title }}</p>
                                    <p class="text-xs text-text-muted">{{ $loan->bookCopy->copy_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td class="{{ $loan->status === 'terlambat' ? 'text-red-600' : 'text-text-primary' }}">
                            {{ $loan->due_date->format('d/m/Y') }}
                        </td>
                        <td>
                            @if($loan->status === 'dipinjam')
                            <span class="badge badge-info">Dipinjam</span>
                            @elseif($loan->status === 'terlambat')
                            <span class="badge badge-warning">Terlambat</span>
                            @else
                            <span class="badge badge-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($loans->count() > 10)
        <div class="mt-4 text-center">
            <a href="{{ route('circulation.index') }}" class="text-primary hover:text-primary-dark font-medium flex items-center justify-center gap-2">
                <span>Lihat Semua Transaksi</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @endif
    </div>
</div>