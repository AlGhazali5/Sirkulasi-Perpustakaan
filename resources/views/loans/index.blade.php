@extends('layouts.app')

@section('title', 'Sirkulasi')
@section('page-title', 'Sirkulasi')
@section('page-subtitle', 'Transaksi peminjaman dan pengembalian buku')

@section('content')
<div class="space-y-6">
    <!-- Redirect Message -->
    <div class="bg-blue-50 border border-blue-200 rounded-xl p-6 text-center">
        <div class="w-16 h-16 mx-auto bg-blue-100 rounded-full flex items-center justify-center mb-4">
            <i data-lucide="refresh-cw" class="w-8 h-8 text-blue-600"></i>
        </div>
        <h3 class="text-xl font-bold text-blue-800 mb-2">Menu Peminjaman Telah Dipindahkan</h3>
        <p class="text-blue-700 mb-4">
            Menu Peminjaman dan Pengembalian telah digabungkan menjadi satu menu Sirkulasi 
            untuk pengelolaan transaksi yang lebih terintegrasi dan efisien.
        </p>
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('circulation.index') }}" class="btn-primary flex items-center gap-2">
                <i data-lucide="refresh-cw" class="w-4 h-4"></i>
                Ke Halaman Sirkulasi
            </a>
            <a href="{{ route('loans.create') }}" class="btn-secondary flex items-center gap-2">
                <i data-lucide="arrow-up-circle" class="w-4 h-4"></i>
                Catat Peminjaman Baru
            </a>
        </div>
    </div>

</div>
@endsection