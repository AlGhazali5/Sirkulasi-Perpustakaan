@extends('layouts.app')

@section('title', 'Data Anggota')
@section('page-title', 'Data Anggota')
@section('page-subtitle', 'Kelola anggota perpustakaan')

@section('content')
<div class="space-y-6">
    <!-- Header with Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Data Anggota</h2>
            <p class="text-text-secondary">Kelola anggota aktif dan non-aktif</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('members.create') }}" class="btn-primary flex items-center gap-2">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                Tambah Anggota
            </a>
        </div>
    </div>

    <!-- Search and Filter -->
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('members.index') }}" class="space-y-4">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Pencarian</label>
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-muted"></i>
                        <input type="text" name="q" value="{{ $q }}" placeholder="Nama, NPM..."
                               class="input-field pl-10">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Prodi</label>
                    <select name="prodi" class="input-field">
                        <option value="">Semua Prodi</option>
                        @foreach($prodiList as $prodi)
                        <option value="{{ $prodi }}" {{ request('prodi') == $prodi ? 'selected' : '' }}>
                            {{ $prodi }}
                        </option>
                        @endforeach
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Status</label>
                    <select name="status" class="input-field">
                        <option value="">Semua Status</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>
                            Kadaluarsa
                        </option>
                        <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>
                            Non-Aktif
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
                        
                        @if(request()->hasAny(['q', 'prodi', 'status']))
                        <a href="{{ route('members.index') }}" class="px-4 py-3 border border-primary-light/30 rounded-lg hover:bg-primary-lighter transition-colors flex items-center gap-2">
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
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-primary/10 flex items-center justify-center">
                <i data-lucide="users" class="w-6 h-6 text-primary"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Total Anggota</p>
                <p class="text-2xl font-bold text-text-primary">{{ $members->total() }}</p>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-emerald-100 flex items-center justify-center">
                <i data-lucide="user-check" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Aktif</p>
                <p class="text-2xl font-bold text-text-primary">{{ $activeCount }}</p>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-amber-100 flex items-center justify-center">
                <i data-lucide="user-x" class="w-6 h-6 text-amber-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Non-Aktif</p>
                <p class="text-2xl font-bold text-text-primary">{{ $inactiveCount }}</p>
            </div>
        </div>
        
        <div class="bg-red-50 rounded-xl p-4 flex items-center gap-3">
            <div class="w-12 h-12 rounded-lg bg-red-100 flex items-center justify-center">
                <i data-lucide="alert-circle" class="w-6 h-6 text-red-600"></i>
            </div>
            <div>
                <p class="text-sm text-text-secondary">Kadaluarsa</p>
                <p class="text-2xl font-bold text-text-primary">{{ $expiredCount }}</p>
            </div>
        </div>
    </div>

    <!-- Members Table -->
    <div class="card">
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th class="w-12">#</th>
                        <th>Nama Anggota</th>
                        <th>Prodi</th>
                        <th>Status Keanggotaan</th>
                        <th>Pinjaman Aktif</th>
                        <th>Denda</th>
                        <th class="w-40">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($members as $member)
                    <tr>
                        <td>{{ $members->firstItem() + $loop->index }}</td>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="user" class="w-5 h-5 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $member->npm }}</p>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ $member->prodi }}
                            </span>
                        </td>
                        <td>
                            @if($member->membership_status === 'Aktif')
                            <span class="badge badge-success">
                                <i data-lucide="check-circle" class="w-3 h-3 mr-1"></i>
                                Aktif
                            </span>
                            @elseif($member->membership_status === 'Kadaluarsa')
                            <span class="badge badge-warning">
                                <i data-lucide="clock" class="w-3 h-3 mr-1"></i>
                                Kadaluarsa
                            </span>
                            @else
                            <span class="badge badge-danger">
                                <i data-lucide="user-x" class="w-3 h-3 mr-1"></i>
                                Non-Aktif
                            </span>
                            @endif
                            <p class="text-xs text-text-muted mt-1">
                                Berakhir: {{ $member->expires_at->format('d M Y') }}
                            </p>
                        </td>
                        <td>
                            <div class="space-y-1">
                                <div class="flex items-center gap-2">
                                    <span class="text-text-primary">{{ $member->active_loan_count }}/2</span>
                                    <div class="flex-1 h-2 bg-primary-lighter rounded-full overflow-hidden">
                                        <div class="h-full bg-primary rounded-full" style="width: {{ ($member->active_loan_count / 2) * 100 }}%"></div>
                                    </div>
                                </div>
                                <p class="text-xs text-text-muted">
                                    @if($member->canBorrow())
                                        <span class="text-emerald-600">Dapat meminjam</span>
                                    @else
                                        <span class="text-red-600">Tidak dapat meminjam</span>
                                    @endif
                                </p>
                            </div>
                        </td>
                        <td>
                            @php
                                $totalFines = $member->loans()
                                    ->whereHas('fine', fn($q) => $q->where('status', 'belum_bayar'))
                                    ->join('fines', 'loans.id', '=', 'fines.loan_id')
                                    ->sum('fines.total_fine');
                            @endphp
                            @if($totalFines > 0)
                            <div class="space-y-1">
                                <span class="text-red-600 font-medium">
                                    Rp {{ number_format($totalFines, 0, ',', '.') }}
                                </span>
                                <p class="text-xs text-text-muted">Belum dibayar</p>
                            </div>
                            @else
                            <span class="text-emerald-600 flex items-center gap-1">
                                <i data-lucide="check-circle" class="w-4 h-4"></i>
                                Lunas
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a href="{{ route('members.show', $member) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Detail">
                                    <i data-lucide="eye" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <a href="{{ route('members.edit', $member) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Edit">
                                    <i data-lucide="edit" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <a href="{{ route('loans.create', ['member' => $member->id]) }}" class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Pinjam Buku">
                                    <i data-lucide="arrow-up-circle" class="w-4 h-4 text-text-secondary"></i>
                                </a>
                                
                                <button onclick="showConfirm('Hapus anggota {{ $member->name }}? Tindakan ini tidak dapat dibatalkan.', () => {
                                    showLoading();
                                    fetch('{{ route('members.destroy', $member) }}', {
                                        method: 'DELETE',
                                        headers: {
                                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                            'Content-Type': 'application/json'
                                        }
                                    }).then(response => {
                                        if (response.ok) {
                                            showToast('Anggota berhasil dihapus', 'success');
                                            setTimeout(() => location.reload(), 1500);
                                        } else {
                                            showToast('Gagal menghapus anggota', 'error');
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
                                    <i data-lucide="users" class="w-8 h-8 text-primary"></i>
                                </div>
                                <p class="text-text-secondary font-medium mb-2">Belum ada data anggota</p>
                                <p class="text-text-muted text-sm mb-4">
                                    @if($q)
                                        Tidak ada anggota yang sesuai pencarian "<strong>{{ $q }}</strong>".
                                    @else
                                        Mulai dengan menambahkan anggota baru.
                                    @endif
                                </p>
                                <a href="{{ route('members.create') }}" class="btn-primary inline-flex items-center gap-2">
                                    <i data-lucide="user-plus" class="w-4 h-4"></i>
                                    Tambah Anggota Pertama
                                </a>
                            </div>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if($members->hasPages())
        <div class="border-t border-primary-light/10 px-6 py-4">
            {{ $members->withQueryString()->links() }}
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
    const prodiSelect = document.querySelector('select[name="prodi"]');
    const statusSelect = document.querySelector('select[name="status"]');
    
    function performSearch() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
            document.querySelector('form[method="GET"]').submit();
        }, 500);
    }
    
    if (searchInput) {
        searchInput.addEventListener('input', performSearch);
    }
    
    if (prodiSelect) {
        prodiSelect.addEventListener('change', performSearch);
    }
    
    if (statusSelect) {
        statusSelect.addEventListener('change', performSearch);
    }
    
    // Initialize membership status tooltips
    document.querySelectorAll('[data-membership-tooltip]').forEach(el => {
        const status = el.getAttribute('data-membership-status');
        const expires = el.getAttribute('data-expires-at');
        let tooltipText = '';
        
        if (status === 'Aktif') {
            tooltipText = `Anggota aktif sampai ${expires}`;
        } else if (status === 'Kadaluarsa') {
            tooltipText = `Keanggotaan kadaluarsa sejak ${expires}`;
        } else {
            tooltipText = 'Anggota non-aktif';
        }
        
        el.setAttribute('title', tooltipText);
    });
</script>
@endsection