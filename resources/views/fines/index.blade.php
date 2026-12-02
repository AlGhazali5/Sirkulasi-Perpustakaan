@extends('layouts.app')

@section('title', 'Denda Keterlambatan')
@section('page-title', 'Denda Keterlambatan')
@section('page-subtitle', 'Kelola denda dari peminjaman terlambat')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Denda Keterlambatan</h2>
            <p class="text-text-secondary">Kelola denda dari peminjaman yang terlambat dikembalikan</p>
        </div>
        
        <div class="flex items-center gap-3">
            <div class="bg-red-50 border border-red-200 rounded-xl px-4 py-2.5">
                <p class="text-sm text-red-700">Denda: <span class="font-bold">Rp 500/hari</span></p>
            </div>
        </div>
    </div>

    <!-- Filter Tabs -->
    <div class="glass-card rounded-2xl p-1">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('fines.index', ['status' => 'belum_bayar']) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $status === 'belum_bayar' ? 'bg-red-100 text-red-800' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="clock" class="w-4 h-4"></i>
                    Belum Bayar
                </span>
            </a>
            
            <a href="{{ route('fines.index', ['status' => 'sudah_bayar']) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $status === 'sudah_bayar' ? 'bg-emerald-100 text-emerald-800' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    Sudah Bayar
                </span>
            </a>
            
            <a href="{{ route('fines.index', ['status' => 'semua']) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $status === 'semua' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="list" class="w-4 h-4"></i>
                    Semua
                </span>
            </a>
        </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6 text-primary"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Total Denda</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Fine::count() }}</p>
            </div>
        </div>
        
        <div class="bg-red-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                <i data-lucide="clock" class="w-6 h-6 text-red-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Belum Bayar</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Fine::where('status', 'belum_bayar')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i data-lucide="check-circle" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Sudah Bayar</p>
                <p class="text-2xl font-bold text-text-primary">{{ \App\Models\Fine::where('status', 'sudah_bayar')->count() }}</p>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="dollar-sign" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Total Nilai</p>
                <p class="text-2xl font-bold text-text-primary">Rp {{ number_format(\App\Models\Fine::sum('total_fine'), 0, ',', '.') }}</p>
            </div>
        </div>
    </div>

    <!-- Fines Table -->
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Anggota</th>
                        <th>Buku</th>
                        <th>Transaksi</th>
                        <th>Keterlambatan</th>
                        <th>Total Denda</th>
                        <th>Status</th>
                        <th class="w-32">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($fines as $fine)
                    <tr>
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
                            <div class="space-y-1">
                                <p class="text-text-primary">{{ $fine->loan->bookCopy->book->title ?? 'Unknown' }}</p>
                                <div class="flex items-center gap-1 text-xs text-text-muted">
                                    <i data-lucide="hash" class="w-3 h-3"></i>
                                    <span>{{ $fine->loan->bookCopy->copy_code }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="space-y-1">
                                <span class="font-mono text-sm">{{ $fine->loan->loan_code }}</span>
                                <div class="text-xs text-text-muted">
                                    <span>Jatuh tempo: {{ $fine->loan->due_date->format('d M') }}</span>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-text-primary font-medium">{{ $fine->late_days }} hari</span>
                                    <div class="text-xs text-text-muted">
                                        @if($fine->late_days > 7)
                                        <span class="text-red-600">(Lebih dari 1 minggu)</span>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-xs text-text-muted">
                                    Rp {{ number_format($fine->fine_per_day, 0, ',', '.') }}/hari
                                </p>
                            </div>
                        </td>
                        <td>
                            <div class="space-y-1">
                                <span class="font-bold text-text-primary">
                                    Rp {{ number_format($fine->total_fine, 0, ',', '.') }}
                                </span>
                                @if($fine->status === 'belum_bayar')
                                <p class="text-xs text-red-600">Belum dibayar</p>
                                @endif
                            </div>
                        </td>
                        <td>
                            @if($fine->status === 'belum_bayar')
                            <span class="badge badge-danger">
                                <i data-lucide="clock" class="w-3 h-3 mr-1"></i>
                                Belum Bayar
                            </span>
                            @else
                            <span class="badge badge-success">
                                <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i>
                                Sudah Bayar
                            </span>
                            @endif
                            
                            @if($fine->paid_at)
                            <p class="text-xs text-text-muted mt-1">
                                {{ $fine->paid_at->format('d M Y') }}
                            </p>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('fines.show', $fine) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                @if($fine->status === 'belum_bayar')
                                <button onclick="showConfirm('Tandai denda Rp {{ number_format($fine->total_fine, 0, ',', '.') }} sebagai LUNAS?', () => {
                                    showLoading();
                                    fetch('{{ route('fines.mark-paid', $fine) }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        }
                                    }).then(response => {
                                        if (response.ok) {
                                            showToast('Denda berhasil ditandai lunas', 'success');
                                            setTimeout(() => location.reload(), 1500);
                                        } else {
                                            showToast('Gagal menandai denda lunas', 'error');
                                            hideLoading();
                                        }
                                    });
                                })" class="p-2 rounded-lg hover:bg-emerald-50 transition-colors" title="Tandai Lunas">
                                    <i data-lucide="dollar-sign" class="w-4 h-4 text-emerald-600"></i>
                                </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7">
                            <div class="py-12 text-center">
                                <div class="w-16 h-16 mx-auto bg-primary-lighter rounded-full flex items-center justify-center mb-4">
                                    @if($status === 'belum_bayar')
                                    <i data-lucide="clock" class="w-8 h-8 text-primary"></i>
                                    @elseif($status === 'sudah_bayar')
                                    <i data-lucide="check-circle" class="w-8 h-8 text-primary"></i>
                                    @else
                                    <i data-lucide="dollar-sign" class="w-8 h-8 text-primary"></i>
                                    @endif
                                </div>
                                <p class="text-text-secondary font-medium mb-2">
                                    @if($status === 'belum_bayar')
                                    Belum ada denda yang belum dibayar
                                    @elseif($status === 'sudah_bayar')
                                    Belum ada denda yang sudah dibayar
                                    @else
                                    Belum ada data denda
                                    @endif
                                </p>
                                <p class="text-text-muted text-sm mb-4">
                                    Denda otomatis tercipta ketika peminjaman terlambat dikembalikan.
                                </p>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($fines->hasPages())
        <div class="border-t border-primary-light/10 px-6 py-4">
            {{ $fines->withQueryString()->links() }}
        </div>
        @endif
    </div>
</div>
@endsection