@extends('layouts.app')

@section('title', 'Laporan')
@section('page-title', 'Laporan Perpustakaan')
@section('page-subtitle', 'Analisis dan statistik sistem perpustakaan')

@section('content')
<div class="space-y-8">
    <!-- Header with Actions -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">{{ $title ?? 'Laporan Perpustakaan' }}</h2>
            <p class="text-text-secondary">Analisis data dan statistik sistem perpustakaan</p>
        </div>
        
        <div class="flex items-center gap-3">
            <a href="{{ route('reports.generate-pdf') }}" class="btn-secondary flex items-center gap-2">
                <i data-lucide="download" class="w-4 h-4"></i>
                Ekspor PDF
            </a>
        </div>
    </div>

    <!-- Report Type Tabs -->
    <div class="glass-card rounded-2xl p-1">
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('reports.index', ['type' => 'summary']) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $type === 'summary' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
                    Ringkasan
                </span>
            </a>
            
            <a href="{{ route('reports.index', ['type' => 'loans', 'period' => $period]) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $type === 'loans' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="arrow-up-circle" class="w-4 h-4"></i>
                    Peminjaman
                </span>
            </a>
            
            <a href="{{ route('reports.index', ['type' => 'fines', 'period' => $period]) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $type === 'fines' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="alert-circle" class="w-4 h-4"></i>
                    Denda
                </span>
            </a>
            
            <a href="{{ route('reports.index', ['type' => 'members', 'period' => $period]) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $type === 'members' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="users" class="w-4 h-4"></i>
                    Anggota
                </span>
            </a>
            
            <a href="{{ route('reports.index', ['type' => 'books', 'period' => $period]) }}" 
               class="px-4 py-3 rounded-lg font-medium transition-colors {{ $type === 'books' ? 'bg-primary text-white' : 'text-text-secondary hover:bg-primary-lighter' }}">
                <span class="flex items-center gap-2">
                    <i data-lucide="book-open" class="w-4 h-4"></i>
                    Buku
                </span>
            </a>
        </div>
    </div>

    <!-- Period Filter -->
    <div class="glass-card rounded-2xl p-5">
        <form method="GET" action="{{ route('reports.index') }}" class="space-y-4">
            <input type="hidden" name="type" value="{{ $type }}">
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="md:col-span-3">
                    <label class="block text-sm font-medium text-text-primary mb-2">Periode Laporan</label>
                    <div class="flex flex-wrap gap-2">
                        <button type="submit" name="period" value="week" 
                            class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'week' ? 'bg-primary text-white' : 'bg-primary-lighter text-text-secondary hover:bg-primary-light' }}">
                            7 Hari Terakhir
                        </button>
                        
                        <button type="submit" name="period" value="month" 
                            class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'month' ? 'bg-primary text-white' : 'bg-primary-lighter text-text-secondary hover:bg-primary-light' }}">
                            30 Hari Terakhir
                        </button>
                        
                        <button type="submit" name="period" value="quarter" 
                            class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'quarter' ? 'bg-primary text-white' : 'bg-primary-lighter text-text-secondary hover:bg-primary-light' }}">
                            90 Hari Terakhir
                        </button>
                        
                        <button type="submit" name="period" value="year" 
                            class="px-4 py-2 rounded-lg font-medium transition-colors {{ $period === 'year' ? 'bg-primary text-white' : 'bg-primary-lighter text-text-secondary hover:bg-primary-light' }}">
                            1 Tahun Terakhir
                        </button>
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">Tanggal</label>
                    <div class="text-sm text-text-primary bg-primary-lighter px-3 py-2 rounded-lg">
                        {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- Report Content -->
    @if($type === 'summary')
        @include('reports.partials.summary')
    @elseif($type === 'loans')
        @include('reports.partials.loans')
    @elseif($type === 'fines')
        @include('reports.partials.fines')
    @elseif($type === 'members')
        @include('reports.partials.members')
    @elseif($type === 'books')
        @include('reports.partials.books')
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Initialize charts if they exist
    document.addEventListener('DOMContentLoaded', function() {
        // This is a placeholder for chart initialization
        // In a real application, you would initialize Chart.js charts here
        console.log('Report page loaded');
    });
</script>
@endsection