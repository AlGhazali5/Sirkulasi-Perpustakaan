<div class="space-y-6">
    <!-- Fines Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Denda</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalFines) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i data-lucide="alert-circle" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Nilai</p>
                    <p class="text-2xl font-bold text-text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-5 h-5 text-emerald-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Belum Bayar</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($unpaidCount) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5 text-amber-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Sudah Bayar</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($paidCount) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5 text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Amount Summary -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-text-primary">Ringkasan Nilai Denda</h3>
                <i data-lucide="pie-chart" class="w-5 h-5 text-primary"></i>
            </div>
            <div class="space-y-4">
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Total Nilai Denda</span>
                    <span class="font-semibold text-text-primary">Rp {{ number_format($totalAmount, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Sudah Dibayar</span>
                    <span class="font-semibold text-emerald-600">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                </div>
                <div class="flex items-center justify-between">
                    <span class="text-text-secondary">Belum Dibayar</span>
                    <span class="font-semibold text-amber-600">Rp {{ number_format($unpaidAmount, 0, ',', '.') }}</span>
                </div>
                <div class="pt-2">
                    <div class="h-2 bg-gray-200 rounded-full overflow-hidden">
                        @if($totalAmount > 0)
                        <div class="h-full bg-gradient-to-r from-emerald-500 to-amber-500" 
                             style="width: {{ ($paidAmount / $totalAmount) * 100 }}%"></div>
                        @endif
                    </div>
                    <div class="flex justify-between text-xs text-text-muted mt-1">
                        <span>{{ $totalAmount > 0 ? number_format(($paidAmount / $totalAmount) * 100, 1) : 0 }}% Lunas</span>
                        <span>{{ $totalAmount > 0 ? number_format(($unpaidAmount / $totalAmount) * 100, 1) : 0 }}% Belum</span>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="card">
            <div class="flex items-center justify-between mb-4">
                <h3 class="font-bold text-text-primary">Status Denda</h3>
                <i data-lucide="trending-up" class="w-5 h-5 text-primary"></i>
            </div>
            <div class="space-y-3">
                <div class="flex items-center justify-between p-3 rounded-lg bg-emerald-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-emerald-100 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-text-primary">Lunas</p>
                            <p class="text-xs text-text-muted">{{ $paidCount }} transaksi</p>
                        </div>
                    </div>
                    <span class="font-semibold text-emerald-600">Rp {{ number_format($paidAmount, 0, ',', '.') }}</span>
                </div>
                
                <div class="flex items-center justify-between p-3 rounded-lg bg-amber-50">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-100 flex items-center justify-center">
                            <i data-lucide="clock" class="w-4 h-4 text-amber-600"></i>
                        </div>
                        <div>
                            <p class="font-medium text-text-primary">Belum Bayar</p>
                            <p class="text-xs text-text-muted">{{ $unpaidCount }} transaksi</p>
                        </div>
                    </div>
                    <span class="font-semibold text-amber-600">Rp {{ number_format($unpaidAmount, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Fines -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Denda Terbaru</h3>
            <i data-lucide="list" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Kode Pinjam</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Keterlambatan</th>
                        <th>Nilai Denda</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($fines->take(10) as $fine)
                    <tr>
                        <td>
                            <span class="font-mono text-sm bg-primary-lighter px-2 py-1 rounded text-primary">
                                {{ $fine->loan->loan_code }}
                            </span>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="user" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $fine->loan->member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $fine->loan->member->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="book" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div class="min-w-0">
                                    <p class="font-medium text-text-primary truncate">{{ $fine->loan->bookCopy->book->title }}</p>
                                    <p class="text-xs text-text-muted">{{ $fine->loan->bookCopy->copy_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $fine->late_days }} hari</td>
                        <td class="font-semibold text-text-primary">Rp {{ number_format($fine->total_fine, 0, ',', '.') }}</td>
                        <td>
                            @if($fine->status === 'lunas')
                            <span class="badge badge-success">Lunas</span>
                            @else
                            <span class="badge badge-warning">Belum Bayar</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($fines->count() > 10)
        <div class="mt-4 text-center">
            <a href="{{ route('fines.index') }}" class="text-primary hover:text-primary-dark font-medium flex items-center justify-center gap-2">
                <span>Lihat Semua Denda</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @endif
    </div>
</div>