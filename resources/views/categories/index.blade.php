@extends('layouts.app')

@section('title', 'Kategori Buku')
@section('page-title', 'Kategori Buku')
@section('page-subtitle', 'Kelola kategori untuk pengelompokan buku')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-text-primary">Kategori Buku</h2>
            <p class="text-text-secondary">Kelola pengelompokan buku berdasarkan kategori</p>
        </div>
        
        <button onclick="openAddModal()" class="btn-primary flex items-center gap-2">
            <i data-lucide="plus" class="w-4 h-4"></i>
            Tambah Kategori
        </button>
    </div>

    <!-- Categories Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($categories as $category)
        <div class="card">
            <div class="flex items-start justify-between mb-4">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center">
                        <i data-lucide="folder" class="w-5 h-5 text-primary"></i>
                    </div>
                    <div>
                        <h3 class="font-semibold text-text-primary">{{ $category->name }}</h3>
                        <p class="text-sm text-text-muted">{{ $category->books_count }} buku</p>
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <button onclick="openEditModal({{ $category->id }}, '{{ $category->name }}', `{{ $category->description ?? '' }}`)" 
                            class="p-2 rounded-lg hover:bg-primary-lighter transition-colors" title="Edit">
                        <i data-lucide="edit" class="w-4 h-4 text-text-secondary"></i>
                    </button>
                    
                    <button onclick="showConfirm('Hapus kategori {{ $category->name }}? Jika kategori ini masih digunakan oleh buku, penghapusan tidak diizinkan.', () => {
                        showLoading();
                        fetch('{{ route('categories.destroy', $category) }}', {
                            method: 'DELETE',
                            headers: {
                                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                                'Content-Type': 'application/json'
                            }
                        }).then(response => {
                            if (response.ok) {
                                showToast('Kategori berhasil dihapus', 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showToast('Gagal menghapus kategori', 'error');
                                hideLoading();
                            }
                        });
                    })" class="p-2 rounded-lg hover:bg-red-50 transition-colors" title="Hapus">
                        <i data-lucide="trash-2" class="w-4 h-4 text-red-500"></i>
                    </button>
                </div>
            </div>
            
            @if($category->description)
            <p class="text-text-secondary text-sm mb-4">{{ $category->description }}</p>
            @endif
            
            <div class="pt-4 border-t border-primary-light/10">
                <p class="text-xs text-text-muted">Digunakan oleh {{ $category->books_count }} buku</p>
            </div>
        </div>
        @empty
        <div class="lg:col-span-3">
            <div class="card py-12 text-center">
                <div class="w-16 h-16 mx-auto bg-primary-lighter rounded-full flex items-center justify-center mb-4">
                    <i data-lucide="folder" class="w-8 h-8 text-primary"></i>
                </div>
                <p class="text-text-secondary font-medium mb-2">Belum ada data kategori</p>
                <p class="text-text-muted text-sm mb-4">
                    Kategori membantu dalam pengelompokan buku berdasarkan topik atau bidang.
                </p>
                <button onclick="openAddModal()" class="btn-primary inline-flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Kategori Pertama
                </button>
            </div>
        </div>
        @endforelse
    </div>
</div>

<!-- Add Modal -->
<div id="addCategoryModal" class="hidden fixed inset-0 flex items-center justify-center z-9999 p-4 bg-black/50">
    <div class="bg-surface rounded-2xl p-6 max-w-md w-full animate-slide-up">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                <i data-lucide="folder-plus" class="w-5 h-5 text-primary"></i>
            </div>
            <h3 class="text-lg font-semibold text-text-primary">Tambah Kategori</h3>
        </div>
        
        <form method="POST" action="{{ route('categories.store') }}" class="space-y-4">
            @csrf
            <div>
                <label class="block text-sm font-medium text-text-primary mb-2">Nama Kategori</label>
                <input type="text" name="name" required 
                       class="input-field" placeholder="Contoh: Teknologi Informasi">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-text-primary mb-2">Deskripsi</label>
                <textarea name="description" rows="3" class="input-field" 
                          placeholder="Deskripsi kategori (opsional)"></textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-primary-light/10">
                <button type="button" onclick="closeAddModal()" class="px-5 py-2.5 rounded-lg font-medium text-text-secondary hover:bg-primary-lighter transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 btn-primary">
                    Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div id="editCategoryModal" class="hidden fixed inset-0 flex items-center justify-center z-9999 p-4 bg-black/50">
    <div class="bg-surface rounded-2xl p-6 max-w-md w-full animate-slide-up">
        <div class="flex items-center gap-3 mb-4">
            <div class="w-10 h-10 rounded-xl bg-primary/10 flex items-center justify-center">
                <i data-lucide="folder-edit" class="w-5 h-5 text-primary"></i>
            </div>
            <h3 class="text-lg font-semibold text-text-primary">Edit Kategori</h3>
        </div>
        
        <form id="editCategoryForm" method="POST" class="space-y-4">
            @csrf
            @method('PUT')
            
            <div>
                <label class="block text-sm font-medium text-text-primary mb-2">Nama Kategori</label>
                <input type="text" name="name" required id="editCategoryName"
                       class="input-field">
            </div>
            
            <div>
                <label class="block text-sm font-medium text-text-primary mb-2">Deskripsi</label>
                <textarea name="description" rows="3" id="editCategoryDescription" 
                          class="input-field"></textarea>
            </div>
            
            <div class="flex justify-end gap-3 pt-4 border-t border-primary-light/10">
                <button type="button" onclick="closeEditModal()" class="px-5 py-2.5 rounded-lg font-medium text-text-secondary hover:bg-primary-lighter transition-colors">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 btn-primary">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Modal functions
    function openAddModal() {
        document.getElementById('addCategoryModal').classList.remove('hidden');
    }
    
    function closeAddModal() {
        document.getElementById('addCategoryModal').classList.add('hidden');
    }
    
    function openEditModal(id, name, description) {
        document.getElementById('editCategoryModal').classList.remove('hidden');
        document.getElementById('editCategoryForm').action = `/categories/${id}`;
        document.getElementById('editCategoryName').value = name;
        document.getElementById('editCategoryDescription').value = description;
    }
    
    function closeEditModal() {
        document.getElementById('editCategoryModal').classList.add('hidden');
    }
    
    // Close modals on background click
    document.addEventListener('click', function(e) {
        if (e.target.id === 'addCategoryModal') closeAddModal();
        if (e.target.id === 'editCategoryModal') closeEditModal();
    });
</script>
@endsection