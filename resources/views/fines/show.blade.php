@extends('layouts.app')

@section('title', 'Detail Denda')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">💰 Detail Denda</h4>
    <a href="{{ route('fines.index') }}" class="btn btn-outline-secondary btn-sm">
        ← Kembali
    </a>
</div>

<div class="row g-3">
    {{-- Informasi Peminjaman --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background:#8B1A1A;">
                📋 Informasi Peminjaman
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <th style="width:45%">Kode Peminjaman</th>
                        <td>{{ $fine->loan->loan_code }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Pinjam</th>
                        <td>{{ $fine->loan->loan_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Jatuh Tempo</th>
                        <td>{{ $fine->loan->due_date->format('d/m/Y') }}</td>
                    </tr>
                    <tr>
                        <th>Tanggal Kembali</th>
                        <td>{{ $fine->loan->return_date ? $fine->loan->return_date->format('d/m/Y') : '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Informasi Anggota --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background:#8B1A1A;">
                👤 Informasi Anggota
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <th style="width:45%">Nama</th>
                        <td>{{ $fine->loan->member->name }}</td>
                    </tr>
                    <tr>
                        <th>NPM</th>
                        <td>{{ $fine->loan->member->npm }}</td>
                    </tr>
                    <tr>
                        <th>Prodi</th>
                        <td>{{ $fine->loan->member->prodi }}</td>
                    </tr>
                    <tr>
                        <th>No. Telepon</th>
                        <td>{{ $fine->loan->member->phone }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Informasi Buku --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background:#8B1A1A;">
                📖 Informasi Buku
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <th style="width:45%">Judul Buku</th>
                        <td>{{ $fine->loan->bookCopy->book->title }}</td>
                    </tr>
                    <tr>
                        <th>Kode Eksemplar</th>
                        <td>{{ $fine->loan->bookCopy->copy_code }}</td>
                    </tr>
                    <tr>
                        <th>Pengarang</th>
                        <td>{{ $fine->loan->bookCopy->book->author }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Perhitungan Denda --}}
    <div class="col-md-6">
        <div class="card shadow-sm h-100">
            <div class="card-header text-white" style="background:#8B1A1A;">
                💰 Perhitungan Denda
            </div>
            <div class="card-body">
                <table class="table table-borderless table-sm mb-0">
                    <tr>
                        <th style="width:45%">Perhitungan</th>
                        <td>
                            {{ $fine->late_days }} hari × Rp 500
                            = <strong>Rp {{ number_format($fine->total_fine, 0, ',', '.') }}</strong>
                        </td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($fine->isPaid())
                                <span class="badge bg-success">Sudah Bayar</span>
                            @else
                                <span class="badge bg-danger">Belum Bayar</span>
                            @endif
                        </td>
                    </tr>
                    @if($fine->isPaid())
                        <tr>
                            <th>Dibayar pada</th>
                            <td>{{ $fine->paid_at->format('d/m/Y') }}</td>
                        </tr>
                        <tr>
                            <th>Dicatat oleh</th>
                            <td>{{ $fine->paidByAdmin->name }}</td>
                        </tr>
                    @endif
                </table>

                @if(!$fine->isPaid())
                    <div class="mt-3">
                        <form method="POST" action="{{ route('fines.mark-paid', $fine) }}">
                            @csrf
                            <button type="submit"
                                    class="btn text-white w-100"
                                    style="background:#8B1A1A;"
                                    onclick="return confirm('Tandai denda ini sebagai lunas?')">
                                ✅ Tandai Lunas
                            </button>
                        </form>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
