@extends('layouts.app')

@section('title', 'Sirkulasi')
@section('page-title', 'Sirkulasi Perpustakaan')
@section('page-subtitle', 'Kelola transaksi peminjaman dan pengembalian buku')

@section('content')
<div class="space-y-8">
    <!-- Header with Tabs -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Manajemen Sirkulasi</h2>
            <p class="text-text-secondary">Transaksi peminjaman dan pengembalian buku perpustakaan</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('loans.create') }}" class="btn-primary flex items-center gap-2">
                <i data-lucide="plus" class="w-4 h-4"></i>
                Catat Peminjaman
            </a>
        </div>
    </div>

    <!-- Tabs Navigation -->
    <div class="flex border-b border-primary-light/20">
        <button 
            onclick="switchTab('borrowing')" 
            id="tab-borrowing" 
            class="tab-button active px-6 py-3 font-medium text-sm flex items-center gap-2"
        >
            <i data-lucide="arrow-up-circle" class="w-4 h-4"></i>
            Peminjaman Aktif
        </button>
        
        <button 
            onclick="switchTab('returned')" 
            id="tab-returned" 
            class="tab-button px-6 py-3 font-medium text-sm flex items-center gap-2"
        >
            <i data-lucide="arrow-down-circle" class="w-4 h-4"></i>
            Transaksi Selesai
        </button>
        
        <button 
            onclick="switchTab('overdue')" 
            id="tab-overdue" 
            class="tab-button px-6 py-3 font-medium text-sm flex items-center gap-2"
        >
            <i data-lucide="alert-circle" class="w-4 h-4"></i>
            Terlambat
        </button>
    </div>

    <!-- Search and Filter -->
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('circulation.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Pencarian</label>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-muted"></i>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Kode peminjaman, nama anggota..."
                               class="input-field pl-10">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Status</label>
                    <select name="status" class="input-field">
                        <option value="">Semua Status</option>
                        <option value="dipinjam" {{ request('status') == 'dipinjam' ? 'selected' : '' }}>
                            Sedang Dipinjam
                        </option>
                        <option value="terlambat" {{ request('status') == 'terlambat' ? 'selected' : '' }}>
                            Terlambat
                        </option>
                        <option value="dikembalikan" {{ request('status') == 'dikembalikan' ? 'selected' : '' }}>
                            Dikembalikan
                        </option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Periode</label>
                    <select name="period" class="input-field">
                        <option value="">Semua Waktu</option>
                        <option value="today" {{ request('period') == 'today' ? 'selected' : '' }}>
                            Hari Ini
                        </option>
                        <option value="week" {{ request('period') == 'week' ? 'selected' : '' }}>
                            7 Hari Terakhir
                        </option>
                        <option value="month" {{ request('period') == 'month' ? 'selected' : '' }}>
                            30 Hari Terakhir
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
                        
                        @if(request()->hasAny(['q', 'status', 'period']))
                        <a href="{{ route('circulation.index') }}" class="px-4 py-3 border border-primary-light/30 rounded-lg hover:bg-primary-lighter transition-colors flex items-center gap-2">
                            <i data-lucide="x" class="w-4 h-4"></i>
                            Reset
                        </a>
                        @endif
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                <i data-lucide="arrow-up-circle" class="w-6 h-6 text-primary"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Sedang Dipinjam</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Loan::whereIn('status', ['dipinjam'])->count() }}</p>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Terlambat</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Loan::where('status', 'terlambat')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Selesai</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Loan::where('status', 'dikembalikan')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-blue-100 flex items-center justify-center">
                <i data-lucide="rotate-ccw" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Diperpanjang</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Loan::where('extension_count', '>', 0)->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Circulation Table -->
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Kode</th>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Tanggal Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($loans as $loan)
                    <tr>
                        <td>{{ $loans->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="font-mono text-sm bg-primary-lighter px-2 py-1 rounded-lg text-primary font-semibold">
                                {{ $loan->loan_code }}
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $loan->member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $loan->member->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="book" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $loan->bookCopy->book->title }}</p>
                                    <p class="text-xs text-text-muted">Kode: {{ $loan->bookCopy->copy_code }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $loan->loan_date->format('d/m/Y') }}</td>
                        <td>
                            <div class="space-y-1">
                                <span class="text-text-primary">{{ $loan->due_date->format('d/m/Y') }}</span>
                                @if($loan->extension_count > 0)
                                <div class="text-xs text-text-muted flex items-center gap-1">
                                    <i data-lucide="rotate-ccw" class="w-3 h-3"></i>
                                    <span>{{ $loan->extension_count }}x perpanjangan</span>
                                </div>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($loan->status === 'dipinjam')
                            <span class="badge badge-info">
                                Sedang Dipinjam
                            </span>
                            @elseif($loan->status === 'terlambat')
                            <span class="badge badge-warning">
                                Terlambat {{ $loan->late_days }} hari
                            </span>
                            @elseif($loan->status === 'dikembalikan')
                            <span class="badge badge-success">
                                Dikembalikan
                                @if($loan->return_date)
                                <div class="text-xs">{{ $loan->return_date->format('d/m/Y') }}</div>
                                @endif
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('loans.show', $loan) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                @if(in_array($loan->status, ['dipinjam', 'terlambat']))
                                <form method="POST" action="{{ route('loans.return', $loan) }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-emerald-50 transition-colors" title="Kembalikan">
                                        <i data-lucide="arrow-down-circle" class="w-4 h-4 text-emerald-600"></i>
                                    </button>
                                </form>
                                
                                @if($loan->canExtend())
                                <form method="POST" action="{{ route('loans.extend', $loan) }}" class="m-0">
                                    @csrf
                                    <button type="submit" class="p-2 rounded-lg hover:bg-blue-50 transition-colors" title="Perpanjang">
                                        <i data-lucide="rotate-ccw" class="w-4 h-4 text-blue-600"></i>
                                    </button>
                                </form>
                                @endif
                                @endif
                                
                                @if($loan->status === 'terlambat' && !$loan->fine()->exists())
                                <a href="{{ route('fines.index') }}" class="p-2 rounded-lg hover:bg-red-50 transition-colors" title="Lihat Denda">
                                    <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                                </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            <div class="py-12 text-center">
                                <div class="w-16 h-16 mx-auto bg-primary-lighter rounded-full flex items-center justify-center mb-4">
                                    <i data-lucide="refresh-cw" class="w-8 h-8 text-primary"></i>
                                </div>
                                <p class="text-text-secondary font-medium mb-2">Belum ada transaksi sirkulasi</p>
                                <p class="text-text-muted text-sm mb-4">
                                    @if(request()->hasAny(['q', 'status', 'period']))
                                        Tidak ada transaksi yang sesuai filter.
                                    @else
                                        Mulai dengan mencatat peminjaman buku.
                                    @endif
                                </p>
                                <a href="{{ route('loans.create') }}" class="btn-primary inline-flex items-center gap-2">
                                    <i data-lucide="plus" class="w-4 h-4"></i>
                                    Catat Peminjaman Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($loans->hasPages())
        <div class="border-t border-primary-light/10 px-6 py-4">
            {{ $loans->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Tab switching functionality
    function switchTab(tabName) {
        // Update active tab styling
        document.querySelectorAll('.tab-button').forEach(tab => {
            tab.classList.remove('active');
        });
        
        document.getElementById(`tab-${tabName}`).classList.add('active');
        
        // Get URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const status = document.querySelector('select[name="status"]');
        
        // Update status filter based on selected tab
        switch(tabName) {
            case 'borrowing':
                if (status) status.value = 'dipinjam';
                break;
            case 'returned':
                if (status) status.value = 'dikembalikan';
                break;
            case 'overdue':
                if (status) status.value = 'terlambat';
                break;
        }
        
        // Submit form to filter data
        document.querySelector('form[method="GET"]').submit();
    }
    
    // Initialize active tab based on current status
    document.addEventListener('DOMContentLoaded', function() {
        const currentStatus = '{{ request('status') }}';
        const tabMapping = {
            'dipinjam': 'borrowing',
            'dikembalikan': 'returned',
            'terlambat': 'overdue'
        };
        
        if (currentStatus in tabMapping) {
            document.querySelectorAll('.tab-button').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(`tab-${tabMapping[currentStatus]}`).classList.add('active');
        }
    });
    
    // Real-time search debounce
    let searchTimeout;
    const searchInput = document.querySelector('input[name="q"]');
    const statusSelect = document.querySelector('select[name="status"]');
    const periodSelect = document.querySelector('select[name="period"]');
    
    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.querySelector('form[method="GET"]').submit();
        }, 500);
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', performSearch);
    }
    
    if (statusSelect) {
        statusSelect.addEventListener('change', performSearch);
    }
    
    if (periodSelect) {
        periodSelect.addEventListener('change', performSearch);
    }
</script>

<style>
    .tab-button {
        color: #64748B;
        border-bottom: 2px solid transparent;
        transition: all 0.2s;
    }
    
    .tab-button:hover {
        color: #5B9BDE;
        border-bottom-color: rgba(91, 155, 222, 0.3);
    }
    
    .tab-button.active {
        color: #5B9BDE;
        border-bottom-color: #5B9BDE;
        font-weight: 600;
    }
    
    .badge {
        display: inline-flex;
        align-items: center;
        padding: 0.375rem 0.75rem;
        border-radius: 9999px;
        font-size: 0.75rem;
        font-weight: 600;
        line-height: 1;
    }
    
    .badge-info {
        background-color: rgba(59, 123, 181, 0.1);
        color: #3B7BB5;
    }
    
    .badge-warning {
        background-color: rgba(245, 158, 11, 0.1);
        color: #F59E0B;
    }
    
    .badge-success {
        background-color: rgba(34, 197, 94, 0.1);
        color: #22C55E;
    }
</style>
@endsection