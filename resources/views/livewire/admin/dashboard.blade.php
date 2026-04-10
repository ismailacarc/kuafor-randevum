<div>
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-purple-700 via-purple-600 to-indigo-600 rounded-2xl p-6 md:p-8 mb-8 text-white relative overflow-hidden">
        <div class="absolute top-0 right-0 w-64 h-64 bg-white/5 rounded-full -mr-20 -mt-20"></div>
        <div class="absolute bottom-0 left-1/2 w-48 h-48 bg-white/5 rounded-full -mb-24"></div>
        <div class="relative">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h1 class="text-2xl md:text-3xl font-bold">Hosgeldin, {{ auth()->user()->name ?? 'Admin' }}!</h1>
                    <p class="text-purple-200 mt-1">Salonunuzun bugunki durumu asagida.</p>
                </div>
                <div class="flex gap-3">
                    <a href="/admin/randevular" class="bg-white/20 backdrop-blur-sm hover:bg-white/30 px-5 py-2.5 rounded-xl text-sm font-medium transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        Yeni Randevu
                    </a>
                    <a href="/admin/takvim" class="bg-white text-purple-700 hover:bg-purple-50 px-5 py-2.5 rounded-xl text-sm font-medium transition flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Takvim
                    </a>
                </div>
            </div>

            @if($pendingCount > 0)
            <div class="mt-4 bg-yellow-400/20 backdrop-blur-sm border border-yellow-400/30 rounded-xl px-4 py-3 flex items-center gap-3">
                <div class="w-8 h-8 bg-yellow-400 rounded-lg flex items-center justify-center flex-shrink-0">
                    <svg class="w-5 h-5 text-yellow-900" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <span class="font-semibold">{{ $pendingCount }} randevu onay bekliyor</span>
                    <span class="text-purple-200 ml-1">-</span>
                    <a href="/admin/randevular" class="text-yellow-300 hover:text-yellow-200 underline ml-1">Simdi incele</a>
                </div>
            </div>
            @endif
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <!-- Bugünkü Randevu -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-purple-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
                <span class="text-xs font-medium text-purple-600 bg-purple-50 px-2 py-1 rounded-lg">Bugun</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $todayAppointments }}</p>
            <p class="text-sm text-gray-500 mt-1">randevu</p>
        </div>

        <!-- Bugünkü Satış -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-green-600 bg-green-50 px-2 py-1 rounded-lg">Bugun</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($todaySales, 0, ',', '.') }} <span class="text-lg">&#8378;</span></p>
            <p class="text-sm text-gray-500 mt-1">ciro</p>
        </div>

        <!-- Haftalık Satış -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <span class="text-xs font-medium text-blue-600 bg-blue-50 px-2 py-1 rounded-lg">Hafta</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($weekSales, 0, ',', '.') }} <span class="text-lg">&#8378;</span></p>
            <p class="text-sm text-gray-500 mt-1">haftalik ciro</p>
        </div>

        <!-- Aylık Satış -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center justify-between mb-3">
                <div class="w-10 h-10 bg-gradient-to-br from-purple-100 to-pink-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="flex items-center gap-1">
                    @if($growthRate > 0)
                        <svg class="w-3 h-3 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 9.707a1 1 0 010-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 01-1.414 1.414L11 7.414V15a1 1 0 11-2 0V7.414L6.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/></svg>
                        <span class="text-xs font-medium text-green-600">%{{ $growthRate }}</span>
                    @elseif($growthRate < 0)
                        <svg class="w-3 h-3 text-red-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M14.707 10.293a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 111.414-1.414L9 12.586V5a1 1 0 012 0v7.586l2.293-2.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                        <span class="text-xs font-medium text-red-600">%{{ $growthRate }}</span>
                    @endif
                </div>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ number_format($monthSales, 0, ',', '.') }} <span class="text-lg">&#8378;</span></p>
            <p class="text-sm text-gray-500 mt-1">aylik ciro</p>
        </div>
    </div>

    <!-- Quick Info Cards -->
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-gradient-to-br from-purple-500 to-purple-700 rounded-2xl p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-purple-200 text-sm">Toplam Musteri</p>
                    <p class="text-2xl font-bold mt-1">{{ $totalCustomers }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
            </div>
            @if($newCustomersThisMonth > 0)
                <p class="text-purple-200 text-xs mt-2">+{{ $newCustomersThisMonth }} bu ay</p>
            @endif
        </div>

        <div class="bg-gradient-to-br from-indigo-500 to-indigo-700 rounded-2xl p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-indigo-200 text-sm">Bu Ay Randevu</p>
                    <p class="text-2xl font-bold mt-1">{{ $monthAppointments }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-indigo-200 text-xs mt-2">{{ $weekAppointments }} bu hafta</p>
        </div>

        <div class="bg-gradient-to-br from-pink-500 to-rose-600 rounded-2xl p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-pink-200 text-sm">Aktif Hizmet</p>
                    <p class="text-2xl font-bold mt-1">{{ $activeServices }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>
                </div>
            </div>
            <p class="text-pink-200 text-xs mt-2">hizmet tanimi</p>
        </div>

        <div class="bg-gradient-to-br from-violet-500 to-purple-700 rounded-2xl p-5 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-violet-200 text-sm">Personel</p>
                    <p class="text-2xl font-bold mt-1">{{ $activeStaff }}</p>
                </div>
                <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
            </div>
            <p class="text-violet-200 text-xs mt-2">aktif personel</p>
        </div>
    </div>

    <!-- Hızlı Bakış Widgets -->
    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-8">

        <!-- Bugün Boş Saatler -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-500">Bugün Boş</span>
            </div>
            <p class="text-3xl font-bold text-gray-900">{{ $freeSlotCount }} <span class="text-lg font-normal text-gray-500">slot</span></p>
            @if($nextFreeFromNow)
                <p class="text-xs text-blue-600 font-medium mt-1">İlk boş: {{ $nextFreeFromNow }}</p>
            @else
                <p class="text-xs text-red-500 font-medium mt-1">Bugün dolu!</p>
            @endif
        </div>

        <!-- Beklenen Ciro -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 bg-emerald-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-500">Beklenen Ciro</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($expectedToday, 0, ',', '.') }} ₺</p>
            <p class="text-xs text-gray-400 mt-1">Bugünkü tüm randevular</p>
        </div>

        <!-- Ortalama Sepet -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-500">Ort. Sepet</span>
            </div>
            <p class="text-2xl font-bold text-gray-900">{{ number_format($avgBasket, 0, ',', '.') }} ₺</p>
            <p class="text-xs text-gray-400 mt-1">Bu ay randevu başına</p>
        </div>

        <!-- İptal Oranı -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 {{ $cancelRate > 20 ? 'bg-red-100' : 'bg-green-100' }} rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 {{ $cancelRate > 20 ? 'text-red-600' : 'text-green-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-500">İptal Oranı</span>
            </div>
            <p class="text-2xl font-bold {{ $cancelRate > 20 ? 'text-red-600' : 'text-gray-900' }}">%{{ $cancelRate }}</p>
            <p class="text-xs text-gray-400 mt-1">{{ $cancelRate > 20 ? 'Yüksek — dikkat!' : 'Bu ay, normal' }}</p>
        </div>

        <!-- En Sadık Müşteri -->
        <div class="bg-white rounded-2xl p-5 shadow-sm border border-gray-100 hover:shadow-md transition">
            <div class="flex items-center gap-2 mb-3">
                <div class="w-8 h-8 bg-pink-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </div>
                <span class="text-xs font-medium text-gray-500">En Sadık Müşteri</span>
            </div>
            @if($topCustomer)
                <p class="text-base font-bold text-gray-900 truncate">{{ $topCustomer->name }}</p>
                <p class="text-xs text-gray-400 mt-1">{{ $topCustomer->cnt }} randevu · {{ number_format($topCustomer->total, 0, ',', '.') }} ₺</p>
            @else
                <p class="text-sm text-gray-400">Bu ay veri yok</p>
            @endif
        </div>

    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <!-- Son 7 Gün Grafik -->
        <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Son 7 Gun Gelir</h2>
                    <p class="text-sm text-gray-500">Gunluk ciro ve randevu sayisi</p>
                </div>
                <div class="text-right">
                    <p class="text-2xl font-bold text-purple-600">{{ number_format($weekSales, 0, ',', '.') }} &#8378;</p>
                    <p class="text-xs text-gray-500">toplam</p>
                </div>
            </div>
            <div class="flex items-end gap-3 h-48">
                @foreach($last7Days as $day)
                <div class="flex-1 flex flex-col items-center gap-1">
                    <span class="text-xs font-bold text-gray-900">{{ $day['count'] }}</span>
                    <div class="w-full bg-gray-100 rounded-xl relative" style="height: 140px">
                        <div class="absolute bottom-0 w-full bg-gradient-to-t from-purple-600 to-purple-400 rounded-xl transition-all duration-500"
                             style="height: {{ $maxDaySales > 0 ? max(8, ($day['sales'] / $maxDaySales) * 100) : 8 }}%">
                        </div>
                    </div>
                    <span class="text-xs text-gray-500 font-medium">{{ $day['date'] }}</span>
                    <span class="text-xs text-gray-400">{{ $day['fullDate'] }}</span>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Popüler Hizmetler -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-bold text-gray-900 mb-1">Populer Hizmetler</h2>
            <p class="text-sm text-gray-500 mb-4">Bu ayin en cok talep edilen islemleri</p>
            <div class="space-y-4">
                @forelse($popularServices as $index => $service)
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-2">
                            <span class="w-6 h-6 rounded-lg bg-gradient-to-br {{ $index === 0 ? 'from-purple-500 to-pink-500' : ($index === 1 ? 'from-indigo-500 to-purple-500' : 'from-violet-400 to-indigo-400') }} text-white text-xs flex items-center justify-center font-bold">{{ $index + 1 }}</span>
                            <span class="text-sm font-medium text-gray-900">{{ $service->name }}</span>
                        </div>
                        <span class="text-sm font-bold text-purple-600">{{ number_format($service->revenue, 0, ',', '.') }} &#8378;</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="flex-1 bg-gray-100 rounded-full h-2">
                            @php $maxCount = $popularServices->first()->count ?? 1; @endphp
                            <div class="bg-gradient-to-r from-purple-500 to-pink-500 h-2 rounded-full" style="width: {{ ($service->count / $maxCount) * 100 }}%"></div>
                        </div>
                        <span class="text-xs text-gray-500">{{ $service->count }} randevu</span>
                    </div>
                </div>
                @empty
                <p class="text-gray-400 text-sm text-center py-4">Bu ay henuz randevu yok</p>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bugünün Programı & Son Randevular -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Bugünün Programı -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Bugunun Programi</h2>
                    <p class="text-sm text-gray-500">{{ now()->translatedFormat('d F Y, l') }}</p>
                </div>
                <span class="bg-purple-100 text-purple-700 px-3 py-1 rounded-lg text-sm font-bold">{{ $todaySchedule->count() }} randevu</span>
            </div>
            <div class="p-4 max-h-96 overflow-y-auto">
                @forelse($todaySchedule as $apt)
                <div class="flex items-start gap-3 p-3 rounded-xl hover:bg-gray-50 transition">
                    <div class="text-center min-w-[50px]">
                        <p class="text-lg font-bold text-purple-600">{{ $apt->appointment_date->format('H:i') }}</p>
                    </div>
                    <div class="w-0.5 h-12 bg-gradient-to-b from-purple-400 to-pink-400 rounded-full flex-shrink-0"></div>
                    <div class="flex-1">
                        <p class="font-semibold text-gray-900">{{ $apt->customer->name }}</p>
                        <p class="text-sm text-gray-500">{{ $apt->services->pluck('name')->join(', ') }}</p>
                        <div class="flex items-center gap-2 mt-1">
                            @if($apt->staff)
                                <span class="text-xs bg-indigo-50 text-indigo-600 px-2 py-0.5 rounded-full">{{ $apt->staff->name }}</span>
                            @endif
                            <span class="text-xs font-semibold {{ $apt->status === 'onaylandi' ? 'text-green-600' : 'text-yellow-600' }}">
                                {{ $apt->status === 'onaylandi' ? 'Onayli' : 'Bekliyor' }}
                            </span>
                            <span class="text-xs font-bold text-purple-600">{{ number_format($apt->total_price, 0, ',', '.') }} &#8378;</span>
                        </div>
                    </div>
                </div>
                @empty
                <div class="text-center py-8">
                    <div class="w-16 h-16 bg-purple-50 rounded-full flex items-center justify-center mx-auto mb-3">
                        <svg class="w-8 h-8 text-purple-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                    <p class="text-gray-500 text-sm">Bugun randevu yok</p>
                    <a href="/admin/randevular" class="text-purple-600 text-sm hover:underline mt-1 inline-block">Randevu olustur</a>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Son Randevular -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
            <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Son Randevular</h2>
                    <p class="text-sm text-gray-500">En son olusturulan randevular</p>
                </div>
                <a href="/admin/randevular" class="text-purple-600 text-sm font-medium hover:underline flex items-center gap-1">
                    Tumunu gor
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                </a>
            </div>
            <div class="divide-y divide-gray-50">
                @forelse($recentAppointments as $appointment)
                <div class="px-6 py-4 hover:bg-gray-50/50 transition">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 bg-gradient-to-br from-purple-400 to-pink-400 rounded-xl flex items-center justify-center text-white text-sm font-bold">
                                {{ mb_substr($appointment->customer->name, 0, 1) }}
                            </div>
                            <div>
                                <p class="font-medium text-gray-900 text-sm">{{ $appointment->customer->name }}</p>
                                <p class="text-xs text-gray-500">{{ $appointment->appointment_date->format('d.m.Y H:i') }} - {{ $appointment->services->pluck('name')->join(', ') }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-bold text-sm text-gray-900">{{ number_format($appointment->total_price, 0, ',', '.') }} &#8378;</p>
                            @if($appointment->status === 'onaylandi')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-700">Onayli</span>
                            @elseif($appointment->status === 'bekliyor')
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-700">Bekliyor</span>
                            @else
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-700">Iptal</span>
                            @endif
                        </div>
                    </div>
                </div>
                @empty
                <div class="px-6 py-8 text-center text-gray-500 text-sm">Henuz randevu yok</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
