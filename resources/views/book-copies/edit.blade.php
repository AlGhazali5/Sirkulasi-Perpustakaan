@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0" style="color:#8B1A1A;font-weight:bold;">Edit Eksemplar Buku</h4>
    <a href="{{ route('books.show', $bookCopy->book) }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
</div>

<div class="mb-3 p-3 rounded" style="background:#FFF9C4;">
    <strong>Buku:</strong> {{ $bookCopy->book->title }}
    @if($bookCopy->book->author)
        &mdash; {{ $bookCopy->book->author }}
    @endif
</div>

<div class="card border-0 shadow-sm" style="max-width:500px;">
    <div class="card-body">
        <form action="{{ route('book-copies.update', $bookCopy) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">Kode Eksemplar <span class="text-danger">*</span></label>
                <input type="text" name="copy_code"
                       class="form-control @error('copy_code') is-invalid @enderror"
                       value="{{ old('copy_code', $bookCopy->copy_code) }}" required maxlength="50">
                @error('copy_code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kondisi <span class="text-danger">*</span></label>
                <select name="condition" class="form-select @error('condition') is-invalid @enderror" required>
                    <option value="">-- Pilih Kondisi --</option>
                    <option value="baik"
                        {{ old('condition', $bookCopy->condition) === 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan"
                        {{ old('condition', $bookCopy->condition) === 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat"
                        {{ old('condition', $bookCopy->condition) === 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
                @error('condition') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                    <option value="">-- Pilih Status --</option>
                    <option value="tersedia"
                        {{ old('status', $bookCopy->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="dipinjam"
                        {{ old('status', $bookCopy->status) === 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="rusak"
                        {{ old('status', $bookCopy->status) === 'rusak' ? 'selected' : '' }}>Rusak</option>
                </select>
                @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white" style="background:#8B1A1A;">Simpan Perubahan</button>
                <a href="{{ route('books.show', $bookCopy->book) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
