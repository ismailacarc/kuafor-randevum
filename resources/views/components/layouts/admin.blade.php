<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Admin Panel' }} - Kuafor Randevum</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#faf5ff', 100: '#f3e8ff', 200: '#e9d5ff', 300: '#d8b4fe',
                            400: '#c084fc', 500: '#a855f7', 600: '#9333ea', 700: '#7e22ce',
                            800: '#6b21a8', 900: '#581c87', 950: '#3b0764'
                        }
                    }
                }
            }
        }
    </script>
    <style>
        .sidebar-link { @apply flex items-center gap-3 px-4 py-2.5 rounded-xl text-sm font-medium transition-all duration-200; }
        .sidebar-link.active { @apply bg-white/15 text-white shadow-lg shadow-purple-900/20; }
        .sidebar-link:not(.active) { @apply text-purple-200 hover:bg-white/10 hover:text-white; }
    </style>
    @livewireStyles
</head>
<body class="bg-gray-50 min-h-screen" x-data="{ sidebarOpen: true, mobileSidebar: false }">
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="hidden lg:flex flex-col w-64 bg-gradient-to-b from-purple-900 via-purple-800 to-indigo-900 text-white fixed h-full z-30" :class="sidebarOpen ? 'w-64' : 'w-20'">
            <!-- Logo -->
            @php $salonName = \App\Models\Setting::get('salon_name', 'Kuafor Randevum'); $logoPath = \App\Models\Setting::get('logo', ''); @endphp
            <div class="p-5 border-b border-white/10">
                <div class="flex items-center gap-3" x-show="sidebarOpen">
                    <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-400 rounded-xl flex items-center justify-center shadow-lg overflow-hidden flex-shrink-0">
                        @if($logoPath)
                            <img src="{{ Storage::url($logoPath) }}" alt="{{ $salonName }}" class="w-full h-full object-contain p-1">
                        @else
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        @endif
                    </div>
                    <div class="min-w-0">
                        <h1 class="font-bold text-lg leading-tight truncate">{{ $salonName }}</h1>
                        <p class="text-purple-300 text-xs">Yonetim Paneli</p>
                    </div>
                </div>
            </div>

            <!-- Navigation -->
            <nav class="flex-1 p-4 space-y-1 overflow-y-auto">
                <p class="text-purple-400 text-xs font-semibold uppercase tracking-wider px-4 mb-2">Ana Menu</p>
                <a href="/admin" class="sidebar-link {{ request()->is('admin') && !request()->is('admin/*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zm10 0a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
                    <span x-show="sidebarOpen">Ozet</span>
                </a>
                <a href="/admin/randevular" class="sidebar-link {{ request()->is('admin/randevular*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    <span x-show="sidebarOpen">Randevular</span>
                    @php $pending = \App\Models\Appointment::where('status','bekliyor')->count(); @endphp
                    @if($pending > 0)
                        <span class="ml-auto bg-pink-500 text-white text-xs font-bold px-2 py-0.5 rounded-full" x-show="sidebarOpen">{{ $pending }}</span>
                    @endif
                </a>
                <a href="/admin/takvim" class="sidebar-link {{ request()->is('admin/takvim*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
                    <span x-show="sidebarOpen">Takvim</span>
                </a>

                <p class="text-purple-400 text-xs font-semibold uppercase tracking-wider px-4 mb-2 mt-6">Finans</p>
                <a href="/admin/mali-bilgiler" class="sidebar-link {{ request()->is('admin/mali-bilgiler*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    <span x-show="sidebarOpen">Mali Bilgiler</span>
                </a>
                <a href="/admin/gelir-gider" class="sidebar-link {{ request()->is('admin/gelir-gider*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span x-show="sidebarOpen">Gelir / Gider</span>
                </a>

                <p class="text-purple-400 text-xs font-semibold uppercase tracking-wider px-4 mb-2 mt-6">Yonetim</p>
                <a href="/admin/uyeler" class="sidebar-link {{ request()->is('admin/uyeler*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-show="sidebarOpen">Musteriler</span>
                </a>
                <a href="/admin/islemler" class="sidebar-link {{ request()->is('admin/islemler*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                    <span x-show="sidebarOpen">Islemler</span>
                </a>
                <a href="/admin/personel" class="sidebar-link {{ request()->is('admin/personel*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    <span x-show="sidebarOpen">Personel</span>
                </a>

                <p class="text-purple-400 text-xs font-semibold uppercase tracking-wider px-4 mb-2 mt-6">Sistem</p>
                <a href="/admin/ayarlar" class="sidebar-link {{ request()->is('admin/ayarlar*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    <span x-show="sidebarOpen">Ayarlar</span>
                </a>
                <a href="/admin/yonetim" class="sidebar-link {{ request()->is('admin/yonetim*') ? 'active' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span x-show="sidebarOpen">Kullanici Yonetimi</span>
                </a>
            </nav>

            <!-- User -->
            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3" x-show="sidebarOpen">
                    <div class="w-9 h-9 bg-gradient-to-br from-pink-400 to-purple-400 rounded-lg flex items-center justify-center text-sm font-bold">
                        {{ substr(auth()->user()->name ?? 'A', 0, 1) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium truncate">{{ auth()->user()->name ?? 'Admin' }}</p>
                        <p class="text-xs text-purple-300 truncate">{{ auth()->user()->role === 'super' ? 'Super Admin' : 'Personel' }}</p>
                    </div>
                    <form method="POST" action="/logout">
                        @csrf
                        <button type="submit" class="p-1.5 hover:bg-white/10 rounded-lg transition" title="Cikis">
                            <svg class="w-4 h-4 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <!-- Mobile Header -->
        <div class="lg:hidden fixed top-0 left-0 right-0 bg-gradient-to-r from-purple-900 to-indigo-900 text-white z-20 px-4 py-3 flex items-center justify-between">
            <button @click="mobileSidebar = !mobileSidebar" class="p-2 hover:bg-white/10 rounded-lg">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
            </button>
            <span class="font-bold">Kuafor Randevum</span>
            <form method="POST" action="/logout">
                @csrf
                <button type="submit" class="p-2 hover:bg-white/10 rounded-lg text-sm">Cikis</button>
            </form>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div x-show="mobileSidebar" x-transition.opacity @click="mobileSidebar = false" class="lg:hidden fixed inset-0 bg-black/50 z-30"></div>

        <!-- Main Content -->
        <main class="flex-1 lg:ml-64 pt-0 lg:pt-0 mt-14 lg:mt-0">
            <div class="p-6 lg:p-8">
                {{ $slot }}
            </div>
        </main>
    </div>
    @livewireScripts
</body>
</html>
