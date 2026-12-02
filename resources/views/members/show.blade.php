@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0" style="color:#8B1A1A;">Detail Anggota</h2>
    <div class="d-flex gap-2">
        <a href="{{ route('members.edit', $member) }}" class="btn btn-outline-primary btn-sm">Edit</a>
        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm">← Kembali</a>
    </div>
</div>

{{-- Member info card --}}
<div class="card shadow-sm mb-4">
    <div class="card-header text-white" style="background:#8B1A1A;">
        <h5 class="mb-0">Informasi Anggota</h5>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="row">
                    <dt class="col-5 text-muted">NPM</dt>
                    <dd class="col-7">{{ $member->npm }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Nama</dt>
                    <dd class="col-7">{{ $member->name }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Program Studi</dt>
                    <dd class="col-7">{{ $member->prodi }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">No. Telepon</dt>
                    <dd class="col-7">{{ $member->phone }}</dd>
                </div>
            </div>
            <div class="col-md-6">
                <div class="row">
                    <dt class="col-5 text-muted">Alamat</dt>
                    <dd class="col-7">{{ $member->address }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Kode Pos</dt>
                    <dd class="col-7">{{ $member->postal_code }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Tgl Daftar</dt>
                    <dd class="col-7">{{ $member->registered_at->format('d/m/Y') }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Tgl Berakhir</dt>
                    <dd class="col-7">{{ $member->expires_at->format('d/m/Y') }}</dd>
                </div>
                <div class="row">
                    <dt class="col-5 text-muted">Status Keanggotaan</dt>
                    <dd class="col-7">
                        @php
                            $status = $member->membership_status;
                            $badge = match($status) {
                                'Aktif'      => 'success',
                                'Kadaluarsa' => 'warning',
                                default      => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $badge }} fs-6">{{ $status }}</span>
                    </dd>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Active loans --}}
@php
    $activeLoans  = $member->loans->whereIn('status', ['dipinjam', 'terlambat']);
    $pastLoans    = $member->loans->whereIn('status', ['dikembalikan']);
@endphp

<div class="card shadow-sm mb-4">
    <div class="card-header" style="background:#FFF9C4; color:#8B1A1A;">
        <h5 class="mb-0">Peminjaman Aktif ({{ $activeLoans->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pinjam</th>
                        <th>Judul Buku</th>
                        <th>Kode Eksemplar</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($activeLoans as $loan)
                        <tr>
                            <td>{{ $loan->loan_code }}</td>
                            <td>{{ $loan->bookCopy?->book?->title ?? '-' }}</td>
                            <td>{{ $loan->bookCopy?->copy_code ?? '-' }}</td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>{{ $loan->due_date->format('d/m/Y') }}</td>
                            <td>
                                @php
                                    $lbadge = match($loan->status) {
                                        'dipinjam'    => 'warning',
                                        'terlambat'   => 'danger',
                                        'dikembalikan'=> 'success',
                                        default       => 'secondary',
                                    };
                                @endphp
                                <span class="badge bg-{{ $lbadge }}">{{ ucfirst($loan->status) }}</span>
                            </td>
                            <td>
                                <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Tidak ada peminjaman aktif.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

{{-- Loan history --}}
<div class="card shadow-sm">
    <div class="card-header" style="background:#FFF9C4; color:#8B1A1A;">
        <h5 class="mb-0">Riwayat Peminjaman ({{ $pastLoans->count() }})</h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Kode Pinjam</th>
                        <th>Judul Buku</th>
                        <th>Tgl Pinjam</th>
                        <th>Tgl Kembali</th>
                        <th>Status</th>
                        <th>Denda</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($pastLoans as $loan)
                        <tr>
                            <td>{{ $loan->loan_code }}</td>
                            <td>{{ $loan->bookCopy?->book?->title ?? '-' }}</td>
                            <td>{{ $loan->loan_date->format('d/m/Y') }}</td>
                            <td>{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($loan->fine)
                                    <span class="badge bg-danger">Terlambat</span>
                                @else
                                    <span class="badge bg-success">Tepat Waktu</span>
                                @endif
                            </td>
                            <td>
                                @if($loan->fine)
                                    Rp {{ number_format($loan->fine->total_fine, 0, ',', '.') }}
                                    @if($loan->fine->isPaid())
                                        <span class="badge bg-success ms-1">Lunas</span>
                                    @else
                                        <span class="badge bg-danger ms-1">Belum Bayar</span>
                                    @endif
                                @else
                                    -
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('loans.show', $loan) }}" class="btn btn-sm btn-outline-secondary">Lihat</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-3">Tidak ada riwayat peminjaman.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
