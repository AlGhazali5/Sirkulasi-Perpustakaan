<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Perpustakaan')</title>
    
    <!-- Tailwind CSS via CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#5B9BDE',
                            light: '#A9D5F5',
                            lighter: '#F3F8FE',
                            dark: '#3B7BB5',
                        },
                        accent: '#75C8F0',
                        surface: '#FFFFFF',
                        text: {
                            primary: '#243B53',
                            secondary: '#64748B',
                            muted: '#94A3B8',
                        },
                    },
                    fontFamily: {
                        sans: ['Inter', 'system-ui', 'sans-serif'],
                    },
                    boxShadow: {
                        'soft': '0 4px 6px -1px rgba(91, 155, 222, 0.1), 0 2px 4px -1px rgba(91, 155, 222, 0.06)',
                        'medium': '0 10px 15px -3px rgba(91, 155, 222, 0.1), 0 4px 6px -2px rgba(91, 155, 222, 0.05)',
                        'glass': '0 8px 32px rgba(91, 155, 222, 0.1)',
                    },
                }
            }
        }
    </script>
    
    <!-- Custom CSS -->
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');
        
        :root {
            font-family: 'Inter', system-ui, sans-serif;
            color: #243B53;
        }
        
        body {
            background: #F3F8FE;
        }
        
        .sidebar-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            border-radius: 0.75rem;
            color: #243B53;
            font-weight: 500;
            transition: all 0.2s;
        }
        
        .sidebar-item:hover {
            background: rgba(91, 155, 222, 0.1);
            color: #5B9BDE;
        }
        
        .sidebar-item.active {
            background: rgba(91, 155, 222, 0.15);
            color: #5B9BDE;
            border-left: 4px solid #5B9BDE;
        }
        
        .card {
            background: #FFFFFF;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 4px 6px -1px rgba(91, 155, 222, 0.1), 0 2px 4px -1px rgba(91, 155, 222, 0.06);
            border: 1px solid rgba(169, 213, 245, 0.1);
            transition: all 0.2s;
        }
        
        .card:hover {
            box-shadow: 0 10px 15px -3px rgba(91, 155, 222, 0.1), 0 4px 6px -2px rgba(91, 155, 222, 0.05);
        }
        
        .input-field {
            width: 100%;
            padding: 0.75rem 1rem;
            background: #FFFFFF;
            border: 1px solid rgba(169, 213, 245, 0.3);
            border-radius: 0.75rem;
            color: #243B53;
            transition: all 0.2s;
        }
        
        .input-field:focus {
            outline: none;
            ring: 2px solid #5B9BDE;
            border-color: transparent;
        }
        
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
            border: 1px solid;
        }
        
        .badge-success {
            background: #ECFDF5;
            color: #065F46;
            border-color: #A7F3D0;
        }
        
        .badge-warning {
            background: #FFFBEB;
            color: #92400E;
            border-color: #FCD34D;
        }
        
        .badge-danger {
            background: #FEF2F2;
            color: #991B1B;
            border-color: #FCA5A5;
        }
        
        .badge-info {
            background: #F3F8FE;
            color: #5B9BDE;
            border-color: rgba(91, 155, 222, 0.3);
        }
        
        .table-modern {
            width: 100%;
            border-collapse: collapse;
            border-radius: 1rem;
            overflow: hidden;
        }
        
        .table-modern thead {
            background: #F3F8FE;
        }
        
        .table-modern th {
            padding: 1rem 1.5rem;
            text-align: left;
            font-size: 0.875rem;
            font-weight: 600;
            color: #243B53;
            letter-spacing: 0.025em;
        }
        
        .table-modern td {
            padding: 1rem 1.5rem;
            font-size: 0.875rem;
            border-top: 1px solid rgba(169, 213, 245, 0.1);
        }
        
        .table-modern tbody tr:hover {
            background: rgba(169, 213, 245, 0.1);
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            box-shadow: 0 8px 32px rgba(91, 155, 222, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .btn-primary {
            background: #5B9BDE;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
        }
        
        .btn-primary:hover {
            background: #3B7BB5;
            box-shadow: 0 10px 15px -3px rgba(91, 155, 222, 0.1), 0 4px 6px -2px rgba(91, 155, 222, 0.05);
        }
        
        .btn-secondary {
            background: white;
            color: #5B9BDE;
            padding: 0.75rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 500;
            transition: all 0.2s;
            border: 1px solid rgba(91, 155, 222, 0.2);
        }
        
        .btn-secondary:hover {
            background: #F3F8FE;
            border-color: rgba(91, 155, 222, 0.4);
        }
    </style>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest"></script>
    
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Custom Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        [x-cloak] { display: none !important; }
        
        /* Toast Notification */
        .toast-notification {
            position: fixed;
            top: 24px;
            right: 24px;
            z-index: 9999;
            min-width: 320px;
            max-width: 400px;
            animation: slideDown 0.3s ease-out;
        }
        
        .toast-notification.hide {
            animation: slideUp 0.3s ease-out forwards;
        }
        
        /* Loading overlay */
        .loading-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9998;
            backdrop-filter: blur(4px);
        }
        
        .loading-spinner {
            width: 48px;
            height: 48px;
            border: 3px solid #F3F8FE;
            border-top-color: #5B9BDE;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            to { transform: rotate(360deg); }
        }
        
        /* Sidebar collapse for mobile */
        @media (max-width: 768px) {
            .sidebar-container {
                position: fixed;
                left: -280px;
                transition: left 0.3s ease;
                z-index: 999;
            }
            
            .sidebar-container.show {
                left: 0;
            }
            
            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 998;
                display: none;
            }
            
            .sidebar-overlay.show {
                display: block;
            }
        }
    </style>
</head>
<body class="bg-primary-lighter font-sans">
    <!-- Loading Overlay (hidden by default) -->
    <div id="global-loading" class="loading-overlay" style="display: none;">
        <div class="loading-spinner"></div>
    </div>
    
    <!-- Toast Container -->
    <div id="toast-container"></div>
    
    <!-- Mobile Sidebar Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay" onclick="toggleSidebar()"></div>
    
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <div id="sidebar" class="sidebar-container w-64 bg-surface shadow-glass flex-shrink-0 md:relative fixed top-0 left-0 h-full z-50 transition-all duration-300">
            <!-- Logo & Brand -->
            <div class="p-6 border-b border-primary-light/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-primary/15 flex items-center justify-center">
                        <i data-lucide="library" class="w-5 h-5 text-primary"></i>
                    </div>
                    <div>
                        <h1 class="font-bold text-lg text-text-primary">Perpustakaan</h1>
                        <p class="text-xs text-text-muted">Sistem Sirkulasi Digital</p>
                    </div>
                </div>
            </div>
            
            <!-- Navigation -->
            <nav class="p-4 space-y-1">
                <a href="{{ route('dashboard') }}" class="sidebar-item {{ request()->routeIs('dashboard*') ? 'active' : '' }}">
                    <i data-lucide="layout-dashboard" class="w-5 h-5"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('members.index') }}" class="sidebar-item {{ request()->routeIs('members*') ? 'active' : '' }}">
                    <i data-lucide="users" class="w-5 h-5"></i>
                    <span>Data Anggota</span>
                </a>
                
                <a href="{{ route('books.index') }}" class="sidebar-item {{ request()->routeIs('books*') ? 'active' : '' }}">
                    <i data-lucide="book-open" class="w-5 h-5"></i>
                    <span>Data Buku</span>
                </a>
                
                <a href="{{ route('book-copies.index') }}" class="sidebar-item {{ request()->routeIs('book-copies*') ? 'active' : '' }}">
                    <i data-lucide="books" class="w-5 h-5"></i>
                    <span>Stok Buku</span>
                </a>
                
                <a href="{{ route('circulation.index') }}" class="sidebar-item {{ request()->routeIs('circulation*') ? 'active' : '' }}">
                    <i data-lucide="refresh-cw" class="w-5 h-5"></i>
                    <span>Sirkulasi</span>
                </a>
                
                <a href="{{ route('fines.index') }}" class="sidebar-item {{ request()->routeIs('fines*') ? 'active' : '' }}">
                    <i data-lucide="alert-circle" class="w-5 h-5"></i>
                    <span>Denda Keterlambatan</span>
                </a>
                
                <a href="{{ route('reports.index') }}" class="sidebar-item {{ request()->routeIs('reports*') ? 'active' : '' }}">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                    <span>Laporan</span>
                </a>
                
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button type="submit" class="sidebar-item w-full text-left hover:bg-red-50 hover:text-red-600">
                        <i data-lucide="log-out" class="w-5 h-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </nav>
            
            <!-- User Profile -->
            <div class="mt-auto p-4 border-t border-primary-light/10">
                <div class="flex items-center gap-3 p-3 rounded-lg bg-primary-lighter">
                    <div class="w-8 h-8 rounded-full bg-primary/20 flex items-center justify-center">
                        <i data-lucide="user" class="w-4 h-4 text-primary"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-text-primary truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-text-muted">Administrator</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                        @csrf
                        <button type="submit" class="p-1.5 hover:bg-white/50 rounded-lg transition-colors" title="Logout">
                            <i data-lucide="log-out" class="w-4 h-4 text-text-muted"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="flex-1 flex flex-col min-w-0">
            <!-- Mobile Header -->
            <div class="md:hidden bg-surface shadow-soft px-4 py-3 flex items-center gap-3">
                <button onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-primary-lighter">
                    <i data-lucide="menu" class="w-5 h-5 text-text-primary"></i>
                </button>
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-primary/15 flex items-center justify-center">
                        <i data-lucide="library" class="w-4 h-4 text-primary"></i>
                    </div>
                    <span class="font-semibold text-text-primary">Perpustakaan</span>
                </div>
            </div>
            
            <!-- Topbar -->
            <div class="bg-surface shadow-soft px-6 py-4 hidden md:flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-semibold text-text-primary">@yield('page-title', 'Dashboard')</h2>
                    <p class="text-sm text-text-muted">@yield('page-subtitle', 'Sistem manajemen perpustakaan digital')</p>
                </div>
                
                <div class="flex items-center gap-4">
                    <!-- Search -->
                    <div class="relative">
                        <i data-lucide="search" class="absolute left-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-text-muted"></i>
                        <input type="text" placeholder="Cari..." class="pl-10 pr-4 py-2.5 bg-primary-lighter border border-primary-light/30 rounded-lg w-64 focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent">
                    </div>
                    
                    <!-- Notifications -->
                    <button class="relative p-2.5 rounded-lg hover:bg-primary-lighter transition-colors">
                        <i data-lucide="bell" class="w-5 h-5 text-text-primary"></i>
                        <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-danger rounded-full"></span>
                    </button>
                </div>
            </div>
            
            <!-- Content Area -->
            <main class="flex-1 p-6 overflow-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="mb-6 bg-emerald-50 border border-emerald-200 rounded-xl p-4 flex items-center gap-3 animate-fade-in">
                        <div class="w-8 h-8 rounded-full bg-emerald-100 flex items-center justify-center">
                            <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-emerald-800 font-medium">{{ session('success') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="p-1 hover:bg-emerald-100 rounded">
                            <i data-lucide="x" class="w-4 h-4 text-emerald-600"></i>
                        </button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="mb-6 bg-red-50 border border-red-200 rounded-xl p-4 flex items-center gap-3 animate-fade-in">
                        <div class="w-8 h-8 rounded-full bg-red-100 flex items-center justify-center">
                            <i data-lucide="alert-circle" class="w-4 h-4 text-red-600"></i>
                        </div>
                        <div class="flex-1">
                            <p class="text-red-800 font-medium">{{ session('error') }}</p>
                        </div>
                        <button onclick="this.parentElement.remove()" class="p-1 hover:bg-red-100 rounded">
                            <i data-lucide="x" class="w-4 h-4 text-red-600"></i>
                        </button>
                    </div>
                @endif
                
                <!-- Page Content -->
                <div class="animate-fade-in">
                    @yield('content')
                </div>
            </main>
        </div>
    </div>
    
    <!-- Alpine.js for interactivity -->
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Sidebar toggle for mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            sidebar.classList.toggle('show');
            overlay.classList.toggle('show');
        }
        
        // Close sidebar on mobile when clicking outside
        document.addEventListener('click', (e) => {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            if (window.innerWidth <= 768 && !sidebar.contains(e.target) && !e.target.closest('.mobile-menu-btn')) {
                sidebar.classList.remove('show');
                overlay.classList.remove('show');
            }
        });
        
        // Global loading indicator
        window.showLoading = function() {
            document.getElementById('global-loading').style.display = 'flex';
        };
        
        window.hideLoading = function() {
            document.getElementById('global-loading').style.display = 'none';
        };
        
        // Toast notification
        window.showToast = function(message, type = 'success', duration = 5000) {
            const container = document.getElementById('toast-container');
            const toastId = 'toast-' + Date.now();
            
            const colors = {
                success: { bg: 'bg-emerald-50', border: 'border-emerald-200', text: 'text-emerald-800', icon: 'check-circle' },
                error: { bg: 'bg-red-50', border: 'border-red-200', text: 'text-red-800', icon: 'alert-circle' },
                warning: { bg: 'bg-amber-50', border: 'border-amber-200', text: 'text-amber-800', icon: 'alert-triangle' },
                info: { bg: 'bg-primary-lighter', border: 'border-primary/30', text: 'text-text-primary', icon: 'info' }
            };
            
            const color = colors[type] || colors.success;
            
            const toast = document.createElement('div');
            toast.id = toastId;
            toast.className = `toast-notification ${color.bg} ${color.border} border rounded-xl p-4 mb-3 flex items-center gap-3`;
            toast.innerHTML = `
                <div class="w-8 h-8 rounded-full ${color.bg.replace('50', '100')} flex items-center justify-center">
                    <i data-lucide="${color.icon}" class="w-4 h-4 ${color.text.replace('800', '600')}"></i>
                </div>
                <div class="flex-1">
                    <p class="${color.text} font-medium">${message}</p>
                </div>
                <button onclick="dismissToast('${toastId}')" class="p-1 hover:${color.bg.replace('50', '100')} rounded">
                    <i data-lucide="x" class="w-4 h-4 ${color.text.replace('800', '600')}"></i>
                </button>
            `;
            
            container.appendChild(toast);
            lucide.createIcons();
            
            // Auto dismiss
            if (duration > 0) {
                setTimeout(() => dismissToast(toastId), duration);
            }
            
            return toastId;
        };
        
        window.dismissToast = function(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.add('hide');
                setTimeout(() => toast.remove(), 300);
            }
        };
        
        // Confirm dialog
        window.showConfirm = function(message, callback) {
            const modalId = 'confirm-modal-' + Date.now();
            const modal = document.createElement('div');
            modal.id = modalId;
            modal.className = 'fixed inset-0 flex items-center justify-center z-9999 p-4 bg-black/50';
            modal.innerHTML = `
                <div class="bg-surface rounded-2xl p-6 max-w-md w-full animate-slide-up">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 flex items-center justify-center">
                            <i data-lucide="alert-triangle" class="w-5 h-5 text-amber-600"></i>
                        </div>
                        <h3 class="text-lg font-semibold text-text-primary">Konfirmasi</h3>
                    </div>
                    <p class="text-text-secondary mb-6">${message}</p>
                    <div class="flex justify-end gap-3">
                        <button onclick="dismissModal('${modalId}')" class="px-5 py-2.5 rounded-lg font-medium text-text-secondary hover:bg-primary-lighter transition-colors">
                            Batal
                        </button>
                        <button onclick="confirmAction('${modalId}')" class="px-5 py-2.5 bg-danger text-white rounded-lg font-medium hover:bg-red-600 transition-colors">
                            Ya, Lanjutkan
                        </button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            lucide.createIcons();
            
            window.confirmAction = function(id) {
                callback();
                dismissModal(id);
            };
            
            window.dismissModal = function(id) {
                const modal = document.getElementById(id);
                if (modal) modal.remove();
            };
        };
        
        // Handle form submissions with loading
        document.addEventListener('submit', function(e) {
            const form = e.target;
            if (form.classList.contains('with-loading')) {
                showLoading();
            }
        });
        
        // Set active sidebar based on current URL
        document.addEventListener('DOMContentLoaded', function() {
            const currentPath = window.location.pathname;
            document.querySelectorAll('.sidebar-item').forEach(item => {
                const href = item.getAttribute('href');
                if (href && currentPath.startsWith(href.replace(window.location.origin, ''))) {
                    item.classList.add('active');
                }
            });
        });
    </script>
    
    @yield('scripts')
</body>
</html>