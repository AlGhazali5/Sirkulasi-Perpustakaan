<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Sistem Perpustakaan Ibik</title>
    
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
        }
        
        .login-input {
            width: 100%;
            padding: 0.875rem 1rem;
            background: #FFFFFF;
            border: 1px solid rgba(169, 213, 245, 0.4);
            border-radius: 0.75rem;
            color: #243B53;
            font-size: 0.9375rem;
            transition: all 0.2s;
        }
        
        .login-input:focus {
            outline: none;
            border-color: #5B9BDE;
            box-shadow: 0 0 0 3px rgba(91, 155, 222, 0.15);
        }
        
        .login-input.error {
            border-color: #EF4444;
        }
        
        .login-button {
            background: linear-gradient(135deg, #5B9BDE 0%, #3B7BB5 100%);
            color: white;
            padding: 0.875rem 1.5rem;
            border-radius: 0.75rem;
            font-weight: 600;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(91, 155, 222, 0.25);
        }
        
        .login-button:hover {
            background: linear-gradient(135deg, #4A8FD4 0%, #2D69A0 100%);
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(91, 155, 222, 0.35);
        }
        
        .login-button:active {
            transform: translateY(0);
        }
        
        .error-message {
            color: #EF4444;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: flex;
            align-items: center;
            gap: 0.375rem;
        }
        
        .password-toggle {
            position: absolute;
            right: 0.875rem;
            top: 50%;
            transform: translateY(-50%);
            background: none;
            border: none;
            color: #64748B;
            cursor: pointer;
            padding: 0.25rem;
        }
        
        .password-toggle:hover {
            color: #5B9BDE;
        }
    </style>
    
    <!-- Lucide Icons -->
    <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
</head>
<body class="bg-primary-lighter min-h-screen flex items-center justify-center p-4">
    <div class="max-w-6xl w-full grid grid-cols-1 lg:grid-cols-2 gap-8 lg:gap-12 items-center">
        <!-- Left Side - Hero Section -->
        <div class="text-center lg:text-left">
            <div class="mb-6 lg:mb-8">
                <div class="inline-flex items-center gap-3 mb-4">
                    <div class="w-12 h-12 rounded-xl bg-primary/10 flex items-center justify-center">
                        <i data-lucide="book-open" class="w-6 h-6 text-primary"></i>
                    </div>
                    <h1 class="text-2xl lg:text-3xl font-bold text-text-primary">
                        Perpustakaan <span class="text-primary">Ibik</span>
                    </h1>
                </div>
                <h2 class="text-3xl lg:text-4xl font-bold text-text-primary mb-4">
                    Sistem Sirkulasi<br>
                    <span class="text-primary">Perpustakaan Digital</span>
                </h2>
                <p class="text-text-secondary text-lg lg:text-xl leading-relaxed max-w-lg mx-auto lg:mx-0">
                    Manajemen koleksi, peminjaman, dan pengembalian buku dengan sistem terintegrasi modern.
                </p>
            </div>
            
            <div class="hidden lg:block space-y-6">
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-primary/10 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="book" class="w-5 h-5 text-primary"></i>
                    </div>
                    <div>
                        <p class="font-medium text-text-primary">Koleksi Buku Lengkap</p>
                        <p class="text-sm text-text-muted">Ribuan judul buku dengan sistem pencarian canggih</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-emerald-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="calendar-check" class="w-5 h-5 text-emerald-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-text-primary">Sirkulasi Otomatis</p>
                        <p class="text-sm text-text-muted">Peminjaman, pengembalian, dan perpanjangan terintegrasi</p>
                    </div>
                </div>
                
                <div class="flex items-center gap-4">
                    <div class="w-10 h-10 rounded-lg bg-blue-100 flex items-center justify-center flex-shrink-0">
                        <i data-lucide="bar-chart-3" class="w-5 h-5 text-blue-600"></i>
                    </div>
                    <div>
                        <p class="font-medium text-text-primary">Laporan Real-time</p>
                        <p class="text-sm text-text-muted">Statistik dan analisis penggunaan perpustakaan</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Right Side - Login Form -->
        <div class="glass-card rounded-2xl p-8 shadow-glass">
            <div class="text-center mb-8">
                <h3 class="text-2xl font-bold text-text-primary mb-2">
                    Login Admin
                </h3>
                <p class="text-text-secondary">
                    Masuk untuk mengelola sistem perpustakaan
                </p>
            </div>
            
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                
                <!-- Email Input -->
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">
                        <span class="flex items-center gap-2">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                            Email
                        </span>
                    </label>
                    <div class="relative">
                        <input
                            type="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            autofocus
                            class="login-input @error('email') error @enderror"
                            placeholder="admin@perpustakaan-ibik.ac.id"
                        >
                    </div>
                    @error('email')
                        <div class="error-message">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Password Input -->
                <div>
                    <label class="block text-sm font-medium text-text-primary mb-2">
                        <span class="flex items-center gap-2">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                            Password
                        </span>
                    </label>
                    <div class="relative">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            class="login-input @error('password') error @enderror pr-12"
                            placeholder="••••••••"
                        >
                        <button 
                            type="button" 
                            class="password-toggle"
                            onclick="togglePasswordVisibility()"
                        >
                            <i data-lucide="eye" id="password-eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="error-message">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            {{ $message }}
                        </div>
                    @enderror
                </div>
                
                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" class="login-button w-full flex items-center justify-center gap-3">
                        <i data-lucide="log-in" class="w-5 h-5"></i>
                        <span>Login ke Dashboard</span>
                    </button>
                </div>
            </form>
            
            <div class="mt-8 pt-6 border-t border-primary-light/10 text-center">
                <p class="text-text-muted text-sm">
                    © {{ date('Y') }} Perpustakaan Ibik. All rights reserved.<br>
                    Sistem Sirkulasi Perpustakaan v1.0
                </p>
            </div>
        </div>
    </div>
    
    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Password visibility toggle
        function togglePasswordVisibility() {
            const passwordInput = document.getElementById('password');
            const eyeIcon = document.getElementById('password-eye');
            
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                eyeIcon.setAttribute('data-lucide', 'eye-off');
            } else {
                passwordInput.type = 'password';
                eyeIcon.setAttribute('data-lucide', 'eye');
            }
            
            // Re-render the icon
            lucide.createIcons();
        }
        
        // Auto-focus email field on page load
        document.addEventListener('DOMContentLoaded', function() {
            const emailInput = document.querySelector('input[name="email"]');
            if (emailInput) emailInput.focus();
        });
        
        // Form validation enhancement
        const form = document.querySelector('form');
        form.addEventListener('submit', function(e) {
            const inputs = form.querySelectorAll('input[required]');
            let isValid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    input.classList.add('error');
                    isValid = false;
                } else {
                    input.classList.remove('error');
                }
            });
            
            if (!isValid) {
                e.preventDefault();
            }
        });
    </script>
</body>
</html>