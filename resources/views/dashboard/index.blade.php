@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')
@section('page-subtitle', 'Ringkasan statistik perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Anggota -->
        <div class="stat-card">
            <div class="stat-card-icon bg-primary/10">
                <i data-lucide="users" class="w-6 h-6 text-primary"></i>
            </div>
            <span class="stat-card-value">{{ $totalMembers }}</span>
            <span class="stat-card-label">Total Anggota</span>
            <div class="mt-4 pt-4 border-t border-primary-light/10">
                <p class="text-xs text-text-muted flex items-center gap-1">
                    <i data-lucide="trending-up" class="w-3 h-3 text-success"></i>
                    <span>+12 dari bulan lalu</span>
                </p>
            </div>
        </div>

        <!-- Total Buku -->
        <div class="stat-card">
            <div class="stat-card-icon bg-accent/10">
                <i data-lucide="book-open" class="w-6 h-6 text-accent"></i>
            </div>
            <span class="stat-card-value">{{ $totalBooks }}</span>
            <span class="stat-card-label">Total Buku</span>
            <div class="mt-4 pt-4 border-t border-primary-light/10">
                <p class="text-xs text-text-muted flex items-center gap-1">
                    <i data-lucide="book" class="w-3 h-3 text-text-muted"></i>
                    <span>{{ $totalBooks }} judul, {{ App\Models\BookCopy::count() }} eksemplar</span>
                </p>
            </div>
        </div>

        <!-- Peminjaman Aktif -->
        <div class="stat-card">
            <div class="stat-card-icon bg-emerald-100">
                <i data-lucide="arrow-up-circle" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <span class="stat-card-value">{{ $activeLoans }}</span>
            <span class="stat-card-label">Buku Dipinjam</span>
            <div class="mt-4 pt-4 border-t border-primary-light/10">
                <p class="text-xs text-text-muted flex items-center gap-1">
                    <i data-lucide="clock" class="w-3 h-3 text-warning"></i>
                    <span>{{ $overdueLoans->count() }} terlambat</span>
                </p>
            </div>
        </div>

        <!-- Denda Belum Bayar -->
        <div class="stat-card">
            <div class="stat-card-icon bg-amber-100">
                <i data-lucide="alert-circle" class="w-6 h-6 text-amber-600"></i>
            </div>
            <span class="stat-card-value">{{ $unpaidFines }}</span>
            <span class="stat-card-label">Denda Belum Bayar</span>
            <div class="mt-4 pt-4 border-t border-primary-light/10">
                <p class="text-xs text-text-muted flex items-center gap-1">
                    <i data-lucide="dollar-sign" class="w-3 h-3 text-text-muted"></i>
                    <span>Rp {{ number_format($unpaidFinesTotal, 0, ',', '.') }}</span>
                </p>
            </div>
        </div>
    </div>

    <!-- Charts and Data Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Chart -->
        <div class="card">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-text-primary">Statistik Peminjaman</h3>
                    <p class="text-sm text-text-muted">6 bulan terakhir</p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-xs text-text-muted">Bulanan</span>
                    <div class="relative w-10 h-5 bg-primary-lighter rounded-full">
                        <div class="absolute top-0.5 left-0.5 w-4 h-4 bg-primary rounded-full"></div>
                    </div>
                </div>
            </div>
            <div class="h-64">
                <canvas id="loanChart"></canvas>
            </div>
        </div>

        <!-- Recent Loans -->
        <div class="card">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h3 class="text-lg font-semibold text-text-primary">Peminjaman Terbaru</h3>
                    <p class="text-sm text-text-muted">5 transaksi terakhir</p>
                </div>
                <a href="{{ route('circulation.index') }}" class="text-primary hover:text-primary-dark text-sm font-medium flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </a>
            </div>
            
            <div class="space-y-4">
                @forelse($recentLoans as $loan)
                <div class="flex items-center justify-between p-4 rounded-lg bg-primary-lighter/30 hover:bg-primary-lighter/50 transition-colors">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                            <i data-lucide="book" class="w-5 h-5 text-primary"></i>
                        </div>
                        <div>
                            <p class="font-medium text-text-primary">{{ $loan->bookCopy->book->title ?? 'Unknown' }}</p>
                            <p class="text-sm text-text-muted">{{ $loan->member->name }} · {{ $loan->loan_date->format('d M Y') }}</p>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="badge {{ $loan->status === 'dikembalikan' ? 'badge-success' : ($loan->status === 'terlambat' ? 'badge-danger' : 'badge-info') }}">
                            {{ ucfirst($loan->status) }}
                        </span>
                        <p class="text-xs text-text-muted mt-1">{{ $loan->loan_code }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center">
                    <div class="w-16 h-16 mx-auto bg-primary-lighter rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="book-open" class="w-8 h-8 text-primary"></i>
                    </div>
                    <p class="text-text-secondary">Belum ada transaksi peminjaman</p>
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Overdue Alerts -->
    @if($overdueLoans->isNotEmpty())
    <div class="card border border-amber-200 bg-amber-50">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600"></i>
            </div>
            <div>
                <h3 class="text-lg font-semibold text-amber-800">Pengingat Pengembalian</h3>
                <p class="text-sm text-amber-700">{{ $overdueLoans->count() }} buku terlambat dikembalikan</p>
            </div>
        </div>
        
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Kode Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Telat (hari)</th>
                        <th>Denda</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($overdueLoans as $loan)
                    <tr>
                        <td>
                            <div class="flex items-center gap-2">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                    <i data-lucide="user" class="w-3 h-3 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium">{{ $loan->member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $loan->member->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td>{{ $loan->bookCopy->book->title ?? 'Unknown' }}</td>
                        <td class="font-mono text-sm">{{ $loan->loan_code }}</td>
                        <td>{{ $loan->due_date->format('d M Y') }}</td>
                        <td>
                            <span class="badge badge-danger">
                                {{ $loan->late_days }} hari
                            </span>
                        </td>
                        <td class="font-medium">
                            Rp {{ number_format($loan->total_fine, 0, ',', '.') }}
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <!-- Top Books -->
    <div class="card">
        <div class="flex items-center justify-between mb-6">
            <div>
                <h3 class="text-lg font-semibold text-text-primary">Buku Terpopuler</h3>
                <p class="text-sm text-text-muted">Buku yang paling sering dipinjam</p>
            </div>
            <a href="{{ route('books.index') }}" class="text-primary hover:text-primary-dark text-sm font-medium flex items-center gap-1">
                <span>Lihat Semua Buku</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($popularBooks as $book)
            <div class="p-4 rounded-xl bg-primary-lighter/30 hover:bg-primary-lighter/50 transition-colors group">
                <div class="flex items-start gap-3">
                    <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <i data-lucide="book-open" class="w-6 h-6 text-primary"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="font-medium text-text-primary truncate">{{ $book->title }}</p>
                        <p class="text-sm text-text-muted">{{ $book->author }}</p>
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center gap-1 text-xs text-text-muted">
                                <i data-lucide="book-open" class="w-3 h-3"></i>
                                <span>{{ $book->loan_count ?? 0 }}x dipinjam</span>
                            </div>
                            <span class="text-xs px-2 py-1 rounded-full bg-primary/10 text-primary">
                                {{ $book->category->name ?? 'Umum' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Chart.js for loan statistics
    document.addEventListener('DOMContentLoaded', function() {
        const ctx = document.getElementById('loanChart').getContext('2d');
        
        // Sample data for the chart
        const loanChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'],
                datasets: [{
                    label: 'Peminjaman',
                    data: [65, 59, 80, 81, 56, 55],
                    borderColor: '#5B9BDE',
                    backgroundColor: 'rgba(91, 155, 222, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }, {
                    label: 'Pengembalian',
                    data: [58, 48, 70, 79, 52, 51],
                    borderColor: '#75C8F0',
                    backgroundColor: 'rgba(117, 200, 240, 0.1)',
                    borderWidth: 2,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#243B53',
                            font: {
                                family: 'Inter'
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(36, 59, 83, 0.9)',
                        titleColor: '#FFFFFF',
                        bodyColor: '#FFFFFF',
                        borderColor: '#5B9BDE',
                        borderWidth: 1
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(169, 213, 245, 0.3)'
                        },
                        ticks: {
                            color: '#64748B'
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(169, 213, 245, 0.3)'
                        },
                        ticks: {
                            color: '#64748B'
                        },
                        beginAtZero: true
                    }
                }
            }
        });
        
        // Make chart accessible globally for updates
        window.loanChart = loanChart;
    });
</script>
@endsection