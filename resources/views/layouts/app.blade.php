<!DOCTYPE html>
<html lang="id" x-data="{ darkMode: localStorage.getItem('darkMode') === 'true', sidebarOpen: true }" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'POS Peminjaman Barang')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    fontFamily: { sans: ['Inter', 'sans-serif'] },
                    colors: {
                        navy: { 900: '#0f172a', 800: '#1e293b', 700: '#334155', 600: '#475569' },
                        neon: { blue: '#60a5fa', purple: '#a78bfa', cyan: '#22d3ee' }
                    }
                }
            }
        }
    </script>
    <style>
        [x-cloak] { display: none !important; }
        * { scrollbar-width: thin; scrollbar-color: #334155 transparent; }
        .glass { background: rgba(255,255,255,0.7); backdrop-filter: blur(16px); border: 1px solid rgba(255,255,255,0.3); }
        .dark .glass { background: rgba(30,41,59,0.7); border-color: rgba(255,255,255,0.08); }
        .gradient-text { background: linear-gradient(135deg, #60a5fa, #a78bfa, #22d3ee); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        .card-glow:hover { box-shadow: 0 0 30px rgba(96,165,250,0.15); }
        .sidebar-link { transition: all 0.2s ease; }
        .sidebar-link:hover, .sidebar-link.active { background: linear-gradient(135deg, rgba(96,165,250,0.15), rgba(167,139,250,0.15)); }
        .sidebar-link.active { border-right: 3px solid #60a5fa; }
        .fade-in { animation: fadeIn 0.4s ease; }
        .slide-up { animation: slideUp 0.5s ease; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        @keyframes slideUp { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        @keyframes shimmer { 0% { background-position: -200% 0; } 100% { background-position: 200% 0; } }
        .skeleton { background: linear-gradient(90deg, #e2e8f0 25%, #f1f5f9 50%, #e2e8f0 75%); background-size: 200% 100%; animation: shimmer 1.5s infinite; }
        .dark .skeleton { background: linear-gradient(90deg, #1e293b 25%, #334155 50%, #1e293b 75%); background-size: 200% 100%; }
        .btn-ripple { position: relative; overflow: hidden; }
        .btn-ripple::after { content: ''; position: absolute; inset: 0; background: radial-gradient(circle, rgba(255,255,255,0.3) 10%, transparent 60%); transform: scale(0); opacity: 0; transition: transform 0.5s, opacity 0.3s; }
        .btn-ripple:active::after { transform: scale(4); opacity: 1; transition: 0s; }
    </style>
</head>
<body class="font-sans bg-gray-50 dark:bg-navy-900 text-gray-800 dark:text-gray-200 min-h-screen transition-colors duration-300">
    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'w-64' : 'w-20'" class="fixed left-0 top-0 h-full z-40 glass dark:border-r dark:border-white/5 transition-all duration-300 flex flex-col">
            <div class="p-4 flex items-center gap-3 border-b border-gray-200/50 dark:border-white/5">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center flex-shrink-0">
                    <i data-lucide="package" class="w-5 h-5 text-white"></i>
                </div>
                <span x-show="sidebarOpen" x-transition class="font-bold text-lg gradient-text whitespace-nowrap">POS Pinjam</span>
            </div>
            <nav class="flex-1 py-4 space-y-1 px-3 overflow-y-auto">
                @php $links = [
                    ['route' => 'dashboard', 'icon' => 'layout-dashboard', 'label' => 'Dashboard'],
                    ['route' => 'items.index', 'icon' => 'box', 'label' => 'Barang'],
                    ['route' => 'categories.index', 'icon' => 'tag', 'label' => 'Kategori'],
                    ['route' => 'borrowings.index', 'icon' => 'hand-helping', 'label' => 'Peminjaman'],
                    ['route' => 'returns.index', 'icon' => 'undo-2', 'label' => 'Pengembalian'],
                    ['route' => 'reports.index', 'icon' => 'file-bar-chart', 'label' => 'Laporan'],
                ]; @endphp
                @foreach($links as $link)
                <a href="{{ route($link['route']) }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs($link['route'].'*') ? 'active text-blue-600 dark:text-neon-blue' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <i data-lucide="{{ $link['icon'] }}" class="w-5 h-5 flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-transition>{{ $link['label'] }}</span>
                </a>
                @endforeach
                @if(auth()->user()->role === 'admin')
                <a href="{{ route('users.index') }}" class="sidebar-link flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium {{ request()->routeIs('users.*') ? 'active text-blue-600 dark:text-neon-blue' : 'text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white' }}">
                    <i data-lucide="users" class="w-5 h-5 flex-shrink-0"></i>
                    <span x-show="sidebarOpen" x-transition>Users</span>
                </a>
                @endif
            </nav>
            <div class="p-3 border-t border-gray-200/50 dark:border-white/5">
                <button @click="sidebarOpen = !sidebarOpen" class="w-full flex items-center justify-center p-2 rounded-xl hover:bg-gray-200/50 dark:hover:bg-white/5 transition">
                    <i data-lucide="panel-left-close" x-show="sidebarOpen" class="w-5 h-5"></i>
                    <i data-lucide="panel-left-open" x-show="!sidebarOpen" class="w-5 h-5"></i>
                </button>
            </div>
        </aside>

        {{-- Main --}}
        <main :class="sidebarOpen ? 'ml-64' : 'ml-20'" class="flex-1 transition-all duration-300">
            {{-- Navbar --}}
            <nav class="sticky top-0 z-30 glass border-b border-gray-200/50 dark:border-white/5 px-6 py-3">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-4">
                        <h2 class="text-lg font-semibold">@yield('header', 'Dashboard')</h2>
                    </div>
                    <div class="flex items-center gap-3">
                        <button @click="darkMode = !darkMode; localStorage.setItem('darkMode', darkMode)" class="p-2 rounded-xl hover:bg-gray-200/50 dark:hover:bg-white/5 transition">
                            <i data-lucide="sun" x-show="darkMode" class="w-5 h-5 text-yellow-400"></i>
                            <i data-lucide="moon" x-show="!darkMode" class="w-5 h-5"></i>
                        </button>
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="flex items-center gap-2 px-3 py-2 rounded-xl hover:bg-gray-200/50 dark:hover:bg-white/5 transition">
                                <div class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-purple-600 flex items-center justify-center text-white text-sm font-bold">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</div>
                                <span class="text-sm font-medium hidden sm:block">{{ auth()->user()->name }}</span>
                                <i data-lucide="chevron-down" class="w-4 h-4"></i>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute right-0 mt-2 w-48 glass rounded-xl shadow-xl py-1 z-50">
                                <div class="px-4 py-2 border-b border-gray-200/50 dark:border-white/5">
                                    <p class="text-sm font-medium">{{ auth()->user()->name }}</p>
                                    <p class="text-xs text-gray-500">{{ ucfirst(auth()->user()->role) }}</p>
                                </div>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-red-500 hover:bg-red-50 dark:hover:bg-red-500/10 flex items-center gap-2">
                                        <i data-lucide="log-out" class="w-4 h-4"></i> Logout
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </nav>

            {{-- Content --}}
            <div class="p-6 fade-in">
                @yield('content')
            </div>
        </main>
    </div>

    @if(session('success'))
    <script>Swal.fire({icon:'success',title:'Berhasil!',text:'{{ session("success") }}',timer:2500,showConfirmButton:false,background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'});</script>
    @endif
    @if(session('error'))
    <script>Swal.fire({icon:'error',title:'Gagal!',text:'{{ session("error") }}',background:document.documentElement.classList.contains('dark')?'#1e293b':'#fff',color:document.documentElement.classList.contains('dark')?'#e2e8f0':'#1e293b'});</script>
    @endif

    <script>lucide.createIcons();</script>
    @stack('scripts')
</body>
</html>
