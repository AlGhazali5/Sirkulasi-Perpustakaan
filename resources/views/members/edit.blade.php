@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0" style="color:#8B1A1A;">Edit Anggota</h2>
    <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary btn-sm">← Kembali</a>
</div>

<div class="card shadow-sm" style="max-width:700px;">
    <div class="card-body">
        <form method="POST" action="{{ route('members.update', $member) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label fw-semibold">NPM <span class="text-danger">*</span></label>
                <input type="text" name="npm" class="form-control @error('npm') is-invalid @enderror"
                       value="{{ old('npm', $member->npm) }}" required maxlength="20">
                @error('npm')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $member->name) }}" required maxlength="255">
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Alamat <span class="text-danger">*</span></label>
                <textarea name="address" class="form-control @error('address') is-invalid @enderror"
                          rows="3" required>{{ old('address', $member->address) }}</textarea>
                @error('address')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">No. Telepon <span class="text-danger">*</span></label>
                    <input type="text" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $member->phone) }}" required maxlength="20">
                    @error('phone')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Kode Pos <span class="text-danger">*</span></label>
                    <input type="text" name="postal_code" class="form-control @error('postal_code') is-invalid @enderror"
                           value="{{ old('postal_code', $member->postal_code) }}" required maxlength="10">
                    @error('postal_code')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                <select name="prodi" id="prodi" class="form-select @error('prodi') is-invalid @enderror" required>
                    <option value="">-- Pilih Prodi --</option>
                    @foreach($prodiList as $prodi)
                        <option value="{{ $prodi }}" @selected(old('prodi', $member->prodi) == $prodi)>{{ $prodi }}</option>
                    @endforeach
                </select>
                @error('prodi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Daftar <span class="text-danger">*</span></label>
                    <input type="date" name="registered_at" id="registered_at"
                           class="form-control @error('registered_at') is-invalid @enderror"
                           value="{{ old('registered_at', $member->registered_at?->format('Y-m-d')) }}" required>
                    @error('registered_at')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
                <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Tanggal Berakhir</label>
                    <input type="text" id="expires_at" name="expires_at_preview"
                           class="form-control bg-light" readonly
                           value="{{ old('expires_at', $member->expires_at?->format('Y-m-d')) }}">
                    <div class="form-text text-muted">Dihitung otomatis oleh sistem (S2=+2thn, lainnya=+4thn)</div>
                </div>
            </div>

            <div class="mb-3 form-check">
                <input type="checkbox" name="is_active" id="is_active" class="form-check-input"
                       value="1" @checked(old('is_active', $member->is_active ? '1' : '0') == '1')>
                <label class="form-check-label" for="is_active">Anggota Aktif</label>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn text-white" style="background:#8B1A1A;">Simpan Perubahan</button>
                <a href="{{ route('members.show', $member) }}" class="btn btn-outline-secondary">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function updateExpiresAt() {
        const prodi = document.getElementById('prodi').value;
        const regDate = document.getElementById('registered_at').value;
        if (!prodi || !regDate) return;
        const years = prodi.startsWith('S2') ? 2 : 4;
        const d = new Date(regDate);
        d.setFullYear(d.getFullYear() + years);
        document.getElementById('expires_at').value = d.toISOString().split('T')[0];
    }
    document.getElementById('prodi').addEventListener('change', updateExpiresAt);
    document.getElementById('registered_at').addEventListener('change', updateExpiresAt);
</script>
@endsection
