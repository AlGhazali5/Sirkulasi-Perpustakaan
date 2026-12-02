@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0" style="color:#8B1A1A;">Detail Peminjaman</h2>
    <a href="{{ route('circulation.index') }}" class="btn btn-outline-secondary btn-sm">← Kembali ke Sirkulasi</a>
</div>

{{-- Header: loan code + status --}}
<div class="card shadow-sm mb-4">
    <div class="card-header text-white d-flex justify-content-between align-items-center" style="background:#8B1A1A;">
        <h5 class="mb-0">{{ $loan->loan_code }}</h5>
        @php
            $badge = match($loan->status) {
                'dipinjam'    => 'warning',
                'terlambat'   => 'danger',
                'dikembalikan'=> 'success',
                default       => 'secondary',
            };
        @endphp
        <span class="badge bg-{{ $badge }} fs-6">{{ ucfirst($loan->status) }}</span>
    </div>
    <div class="card-body">
        <div class="row g-3">
            {{-- Loan dates --}}
            <div class="col-md-6">
                <h6 class="text-muted text-uppercase small mb-2">Informasi Peminjaman</h6>
                <dl class="row mb-0">
                    <dt class="col-6">Tanggal Pinjam</dt>
                    <dd class="col-6">{{ $loan->loan_date->format('d/m/Y') }}</dd>

                    <dt class="col-6">Jatuh Tempo</dt>
                    <dd class="col-6">{{ $loan->due_date->format('d/m/Y') }}</dd>

                    <dt class="col-6">Tgl Kembali</dt>
                    <dd class="col-6">{{ $loan->return_date ? $loan->return_date->format('d/m/Y') : '-' }}</dd>

                    <dt class="col-6">Perpanjangan</dt>
                    <dd class="col-6">{{ $loan->extension_count }}x</dd>

                    <dt class="col-6">Dicatat oleh</dt>
                    <dd class="col-6">{{ $loan->admin?->name ?? '-' }}</dd>
                </dl>
            </div>

            {{-- Action buttons --}}
            <div class="col-md-6">
                <h6 class="text-muted text-uppercase small mb-2">Aksi</h6>
                <div class="d-flex flex-column gap-2" style="max-width:240px;">
                    @if($loan->canExtend())
                        <form method="POST" action="{{ route('loans.extend', $loan) }}">
                            @csrf
                            <button type="submit" class="btn text-white w-100" style="background:#8B1A1A;">
                                📅 Perpanjang +7 Hari
                            </button>
                        </form>
                    @endif

                    @if($loan->status !== 'dikembalikan')
                        <form method="POST" action="{{ route('loans.return', $loan) }}"
                              onsubmit="return confirm('Tandai buku ini sudah dikembalikan?')">
                            @csrf
                            <button type="submit" class="btn text-white w-100" style="background:#8B1A1A;">
                                ✅ Tandai Dikembalikan
                            </button>
                        </form>
                    @endif

                    @if($loan->status === 'dikembalikan' && !$loan->canExtend())
                        <p class="text-muted small">Tidak ada aksi yang tersedia.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    {{-- Member card --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header" style="background:#FFF9C4; color:#8B1A1A;">
                <h6 class="mb-0">Anggota</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">Nama</dt>
                    <dd class="col-7">
                        <a href="{{ route('members.show', $loan->member) }}">{{ $loan->member?->name }}</a>
                    </dd>

                    <dt class="col-5">NPM</dt>
                    <dd class="col-7">{{ $loan->member?->npm }}</dd>

                    <dt class="col-5">Prodi</dt>
                    <dd class="col-7">{{ $loan->member?->prodi }}</dd>

                    <dt class="col-5">Telepon</dt>
                    <dd class="col-7">{{ $loan->member?->phone }}</dd>

                    <dt class="col-5">Status</dt>
                    <dd class="col-7">
                        @if($loan->member)
                            @php
                                $mStatus = $loan->member->membership_status;
                                $mBadge  = match($mStatus) {
                                    'Aktif'      => 'success',
                                    'Kadaluarsa' => 'warning',
                                    default      => 'secondary',
                                };
                            @endphp
                            <span class="badge bg-{{ $mBadge }}">{{ $mStatus }}</span>
                        @else
                            -
                        @endif
                    </dd>
                </dl>
            </div>
        </div>
    </div>

    {{-- Book card --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header" style="background:#FFF9C4; color:#8B1A1A;">
                <h6 class="mb-0">Buku</h6>
            </div>
            <div class="card-body">
                <dl class="row mb-0">
                    <dt class="col-5">Judul</dt>
                    <dd class="col-7">{{ $loan->bookCopy?->book?->title ?? '-' }}</dd>

                    <dt class="col-5">Pengarang</dt>
                    <dd class="col-7">{{ $loan->bookCopy?->book?->author ?? '-' }}</dd>

                    <dt class="col-5">Kode Eksemplar</dt>
                    <dd class="col-7">{{ $loan->bookCopy?->copy_code ?? '-' }}</dd>

                    <dt class="col-5">Kondisi</dt>
                    <dd class="col-7">{{ $loan->bookCopy?->condition ?? '-' }}</dd>
                </dl>
            </div>
        </div>
    </div>
</div>

{{-- Fine card --}}
@if($loan->fine)
    <div class="card shadow-sm border-danger">
        <div class="card-header bg-danger text-white">
            <h6 class="mb-0">Informasi Denda</h6>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <dl class="row mb-0">
                        <dt class="col-6">Hari Terlambat</dt>
                        <dd class="col-6">{{ $loan->fine->late_days }} hari</dd>

                        <dt class="col-6">Denda/Hari</dt>
                        <dd class="col-6">Rp {{ number_format($loan->fine->fine_per_day, 0, ',', '.') }}</dd>

                        <dt class="col-6">Total Denda</dt>
                        <dd class="col-6 fw-bold">Rp {{ number_format($loan->fine->total_fine, 0, ',', '.') }}</dd>

                        <dt class="col-6">Status</dt>
                        <dd class="col-6">
                            @if($loan->fine->isPaid())
                                <span class="badge bg-success">Lunas</span>
                            @else
                                <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </dd>
                    </dl>
                </div>
            </div>
            <div class="mt-3">
                <a href="{{ route('fines.show', $loan->fine) }}" class="btn btn-sm btn-outline-danger">
                    Lihat Detail Denda
                </a>
            </div>
        </div>
    </div>
@endif
@endsection
