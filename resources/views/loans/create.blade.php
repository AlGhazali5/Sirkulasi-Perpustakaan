@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0" style="color:#8B1A1A;">Tambah Peminjaman</h2>
    <a href="{{ route('circulation.index') }}" class="btn btn-outline-secondary btn-sm">← Kembali ke Sirkulasi</a>
</div>

<div class="card shadow-sm" style="max-width:600px;">
    <div class="card-body">
        <form method="POST" action="{{ route('loans.store') }}">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Anggota <span class="text-danger">*</span></label>
                <select name="member_id" class="form-select @error('member_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Anggota --</option>
                    @foreach($members as $member)
                        <option value="{{ $member->id }}"
                            @selected(old('member_id') == $member->id)>
                            {{ $member->npm }} — {{ $member->name }}
                        </option>
                    @endforeach
                </select>
                @error('member_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold">Eksemplar Buku <span class="text-danger">*</span></label>
                <select name="book_copy_id" class="form-select @error('book_copy_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Buku --</option>
                    @foreach($books as $book)
                        @foreach($book->availableCopies as $copy)
                            <option value="{{ $copy->id }}"
                                @selected(old('book_copy_id') == $copy->id)>
                                {{ $book->title }} — {{ $copy->copy_code }}
                            </option>
                        @endforeach
                    @endforeach
                </select>
                @error('book_copy_id')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="alert alert-info small p-2">
                <strong>Ketentuan:</strong> Peminjaman minimal 1 minggu (7 hari). Dapat diperpanjang 1 minggu setiap kali.
                Keterlambatan dikenakan denda Rp 500/hari.
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white" style="background:#8B1A1A;">Catat Peminjaman</button>
                <a href="{{ route('circulation.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
