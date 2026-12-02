@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0" style="color:#8B1A1A;font-weight:bold;">Tambah Buku</h4>
    <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
</div>

<div class="card border-0 shadow-sm" style="max-width:700px;">
    <div class="card-body">
        <form action="{{ route('books.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Judul Buku <span class="text-danger">*</span></label>
                <input type="text" name="title" class="form-control @error('title') is-invalid @enderror"
                       value="{{ old('title') }}" required maxlength="255">
                @error('title') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">ISBN</label>
                <input type="text" name="isbn" class="form-control @error('isbn') is-invalid @enderror"
                       value="{{ old('isbn') }}" maxlength="20">
                @error('isbn') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Penulis / Pencipta <span class="text-danger">*</span></label>
                <input type="text" name="author" class="form-control @error('author') is-invalid @enderror"
                       value="{{ old('author') }}" required maxlength="255">
                @error('author') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Kategori <span class="text-danger">*</span></label>
                <select name="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>
                        {{ $cat->name }}
                    </option>
                    @endforeach
                </select>
                @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Penerbit</label>
                <input type="text" name="publisher" class="form-control @error('publisher') is-invalid @enderror"
                       value="{{ old('publisher') }}" maxlength="255">
                @error('publisher') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Tahun Terbit</label>
                <input type="number" name="published_year"
                       class="form-control @error('published_year') is-invalid @enderror"
                       value="{{ old('published_year') }}" min="1000" max="9999" maxlength="4">
                @error('published_year') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Deskripsi</label>
                <textarea name="description" class="form-control @error('description') is-invalid @enderror"
                          rows="4">{{ old('description') }}</textarea>
                @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white" style="background:#8B1A1A;">Simpan</button>
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection
