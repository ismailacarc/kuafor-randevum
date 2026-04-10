@php
    $salonName   = \App\Models\Setting::get('salon_name', 'Kuafor Randevum');
    $themeColor  = \App\Models\Setting::get('theme_color', '#16a34a');
    $logoPath    = \App\Models\Setting::get('logo', '');
    $salonPhone  = \App\Models\Setting::get('phone', '');
@endphp
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? $salonName }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        :root { --theme: {{ $themeColor }}; }
        .hero-bg { background-color: {{ $themeColor }}; }
        .hero-bg-dark { background-color: color-mix(in srgb, {{ $themeColor }} 80%, black); }
        .fade-in { animation: fadeIn 0.5s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
    @livewireStyles
</head>
<body class="bg-gray-50 min-h-screen">
    <!-- Header -->
    <header class="hero-bg text-white">
        <div class="max-w-4xl mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <a href="/" class="flex items-center gap-3">
                    <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center backdrop-blur-sm overflow-hidden">
                        @if($logoPath)
                            <img src="{{ Storage::url($logoPath) }}" alt="{{ $salonName }}" class="w-full h-full object-contain p-1">
                        @else
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        @endif
                    </div>
                    <div>
                        <h1 class="text-xl font-bold">{{ $salonName }}</h1>
                        <p class="text-white/70 text-xs">Online Randevu Sistemi</p>
                    </div>
                </a>
                <span class="text-sm bg-white/10 backdrop-blur-sm px-4 py-2 rounded-full text-white/80">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    Online randevu
                </span>
            </div>

            <!-- Hero Section -->
            <div class="py-10 text-center">
                <h2 class="text-3xl md:text-4xl font-bold mb-3">Hızlı ve Kolay Randevu</h2>
                <p class="text-white/70 text-lg max-w-xl mx-auto">İstediğiniz işlemi seçin, size uygun tarih ve saati belirleyin. Randevunuz anında oluşturulsun.</p>
                <div class="flex justify-center gap-6 mt-6">
                    <div class="flex items-center gap-2 text-white/80 text-sm">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        7/24 Online
                    </div>
                    <div class="flex items-center gap-2 text-white/80 text-sm">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        Hızlı Onay
                    </div>
                    <div class="flex items-center gap-2 text-white/80 text-sm">
                        <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                        WhatsApp Bildirim
                    </div>
                </div>
            </div>
        </div>
        <!-- Wave divider -->
        <div class="relative">
            <svg class="w-full h-12 text-gray-50" viewBox="0 0 1440 48" fill="currentColor" preserveAspectRatio="none">
                <path d="M0,48 L0,16 Q360,0 720,16 Q1080,32 1440,16 L1440,48 Z"/>
            </svg>
        </div>
    </header>

    <!-- Main Content -->
    <main class="max-w-3xl mx-auto py-2 px-4 -mt-4 fade-in">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="mt-12 bg-white border-t">
        <div class="max-w-4xl mx-auto px-4 py-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-center md:text-left">
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">{{ $salonName }}</h3>
                    <p class="text-sm text-gray-500">Profesyonel kuaför hizmetleri için online randevu sistemi.</p>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">Hizmetlerimiz</h3>
                    <ul class="text-sm text-gray-500 space-y-1">
                        @foreach(\App\Models\Service::where('is_active', true)->limit(3)->get() as $s)
                            <li>{{ $s->name }}</li>
                        @endforeach
                    </ul>
                </div>
                <div>
                    <h3 class="font-bold text-gray-900 mb-2">İletişim</h3>
                    <div class="flex flex-col items-center md:items-start gap-2 text-sm text-gray-500">
                        @if($salonPhone)
                        <div class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" style="color:{{ $themeColor }}"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            {{ $salonPhone }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="border-t mt-6 pt-6 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} {{ $salonName }}. Tüm hakları saklıdır.
            </div>
        </div>
    </footer>
    @livewireScripts
</body>
</html>
