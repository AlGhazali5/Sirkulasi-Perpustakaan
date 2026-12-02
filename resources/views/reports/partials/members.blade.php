<div class="space-y-6">
    <!-- Members Statistics -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <div class="bg-primary-lighter rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Total Anggota</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($totalMembers) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                    <i data-lucide="users" class="w-5 h-5 text-primary"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-emerald-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Aktif</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($activeMembers) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center">
                    <i data-lucide="user-check" class="w-5 h-5 text-emerald-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-amber-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Kadaluarsa</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($expiredMembers) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-amber-100 flex items-center justify-center">
                    <i data-lucide="user-x" class="w-5 h-5 text-amber-600"></i>
                </div>
            </div>
        </div>
        
        <div class="bg-blue-50 rounded-xl p-4">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-text-secondary">Rata-rata Pinjam</p>
                    <p class="text-2xl font-bold text-text-primary">{{ number_format($avgLoansPerMember, 1) }}</p>
                </div>
                <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center">
                    <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-600"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Program Studi Distribution -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Distribusi Program Studi</h3>
            <i data-lucide="pie-chart" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Program Studi</th>
                        <th>Total</th>
                        <th>Aktif</th>
                        <th>Persentase Aktif</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($programStats as $program)
                    <tr>
                        <td class="text-text-primary font-medium">{{ $program->program_studi }}</td>
                        <td class="text-text-primary">{{ $program->count }}</td>
                        <td>{{ $program->active_count }}</td>
                        <td>
                            @if($program->count > 0)
                            <span class="px-3 py-1 rounded-full text-xs font-medium 
                                {{ ($program->active_count / $program->count) >= 0.8 ? 'bg-emerald-100 text-emerald-800' : 
                                   ($program->active_count / $program->count) >= 0.5 ? 'bg-amber-100 text-amber-800' : 
                                   'bg-red-100 text-red-800' }}">
                                {{ number_format(($program->active_count / $program->count) * 100, 1) }}%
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

    <!-- Recent Members -->
    <div class="card">
        <div class="flex items-center justify-between mb-4">
            <h3 class="font-bold text-text-primary">Anggota Terbaru</h3>
            <i data-lucide="list" class="w-5 h-5 text-primary"></i>
        </div>
        <div class="overflow-x-auto">
            <table class="table-modern">
                <thead>
                    <tr>
                        <th>Nama</th>
                        <th>NPM</th>
                        <th>Program Studi</th>
                        <th>Tanggal Daftar</th>
                        <th>Kadaluarsa</th>
                        <th>Total Pinjam</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($members->take(10) as $member)
                    <tr>
                        <td>
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center flex-shrink-0">
                                    <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                                </div>
                                <div>
                                    <p class="font-medium text-text-primary">{{ $member->name }}</p>
                                    <p class="text-xs text-text-muted">{{ $member->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="text-text-primary">{{ $member->npm }}</td>
                        <td>
                            <span class="px-3 py-1 rounded-full text-xs font-medium bg-primary/10 text-primary">
                                {{ $member->program_studi }}
                            </span>
                        </td>
                        <td class="text-text-primary">{{ $member->registered_at->format('d/m/Y') }}</td>
                        <td class="{{ $member->expires_at->isPast() ? 'text-red-600' : 'text-text-primary' }}">
                            {{ $member->expires_at->format('d/m/Y') }}
                        </td>
                        <td class="font-semibold text-text-primary">{{ $member->loans_count }}</td>
                        <td>
                            @if($member->is_active && $member->expires_at->isFuture())
                            <span class="badge badge-success">Aktif</span>
                            @elseif(!$member->is_active)
                            <span class="badge badge-danger">Non-Aktif</span>
                            @else
                            <span class="badge badge-warning">Kadaluarsa</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        @if($members->count() > 10)
        <div class="mt-4 text-center">
            <a href="{{ route('members.index') }}" class="text-primary hover:text-primary-dark font-medium flex items-center justify-center gap-2">
                <span>Lihat Semua Anggota</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
        @endif
    </div>
</div>