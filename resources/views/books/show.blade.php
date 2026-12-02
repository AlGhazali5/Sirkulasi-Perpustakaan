@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0" style="color:#8B1A1A;font-weight:bold;">Detail Buku</h4>
    <div class="d-flex gap-2">
        <a href="{{ route('books.edit', $book) }}" class="btn btn-sm btn-outline-primary">Edit</a>
        <a href="{{ route('books.index') }}" class="btn btn-sm btn-outline-secondary">← Kembali</a>
    </div>
</div>

<div class="row g-4">
    {{-- Book Info --}}
    <div class="col-md-5">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header" style="background:#8B1A1A;color:#FFF9C4;font-weight:bold;">
                Informasi Buku
            </div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr>
                        <th style="width:35%;">Judul</th>
                        <td>{{ $book->title }}</td>
                    </tr>
                    <tr>
                        <th>ISBN</th>
                        <td>{{ $book->isbn ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penulis</th>
                        <td>{{ $book->author }}</td>
                    </tr>
                    <tr>
                        <th>Kategori</th>
                        <td>{{ $book->category->name ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Penerbit</th>
                        <td>{{ $book->publisher ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Tahun Terbit</th>
                        <td>{{ $book->published_year ?? '-' }}</td>
                    </tr>
                    <tr>
                        <th>Deskripsi</th>
                        <td>{{ $book->description ?? '-' }}</td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    {{-- Copies --}}
    <div class="col-md-7">
        <div class="card border-0 shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center"
                 style="background:#8B1A1A;color:#FFF9C4;">
                <span class="fw-bold">Daftar Eksemplar</span>
                <a href="{{ route('book-copies.create', $book) }}"
                   class="btn btn-sm btn-outline-light">+ Tambah Eksemplar</a>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Kode Eksemplar</th>
                                <th>Kondisi</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($book->copies as $i => $copy)
                            <tr>
                                <td>{{ $i + 1 }}</td>
                                <td>{{ $copy->copy_code }}</td>
                                <td>
                                    @if($copy->condition === 'baik')
                                        <span class="badge bg-success">Baik</span>
                                    @elseif($copy->condition === 'rusak_ringan')
                                        <span class="badge bg-warning text-dark">Rusak Ringan</span>
                                    @else
                                        <span class="badge bg-danger">Rusak Berat</span>
                                    @endif
                                </td>
                                <td>
                                    @if($copy->status === 'tersedia')
                                        <span class="badge bg-success">Tersedia</span>
                                    @elseif($copy->status === 'dipinjam')
                                        <span class="badge bg-warning text-dark">Dipinjam</span>
                                    @else
                                        <span class="badge bg-danger">Rusak</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('book-copies.edit', $copy) }}"
                                       class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form action="{{ route('book-copies.destroy', $copy) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Hapus eksemplar ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-3">
                                    Belum ada eksemplar. <a href="{{ route('book-copies.create', $book) }}">Tambah sekarang</a>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
