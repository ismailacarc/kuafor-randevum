<div>
    <h1 class="text-2xl font-bold text-gray-900">Ayarlar</h1>
    <p class="text-gray-500 mb-6">Salon ayarlarını düzenleyin</p>

    @if(session('success'))
        <div class="bg-purple-100 text-purple-700 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            {{ session('success') }}
        </div>
    @endif

    <form wire:submit="save" class="space-y-6">

        {{-- Salon Bilgileri --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <div class="w-7 h-7 bg-purple-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                </div>
                Salon Bilgileri
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Salon Adı</label>
                    <input type="text" wire:model="salon_name" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Telefon</label>
                    <input type="text" wire:model="phone" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent">
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Adres</label>
                    <textarea wire:model="address" rows="2" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
                </div>
            </div>
        </div>

        {{-- Tema Özelleştirme --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold mb-1 flex items-center gap-2">
                <div class="w-7 h-7 bg-pink-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-pink-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>
                </div>
                Tema & Görünüm
            </h2>
            <p class="text-sm text-gray-500 mb-5">Müşteri randevu sayfasının rengi ve logosu</p>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                {{-- Renk Seçimi --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Tema Rengi (Müşteri Sayfası)</label>
                    @php
                        $colors = [
                            '#16a34a' => ['label' => 'Yeşil', 'bg' => 'bg-green-600'],
                            '#9333ea' => ['label' => 'Mor', 'bg' => 'bg-purple-600'],
                            '#2563eb' => ['label' => 'Mavi', 'bg' => 'bg-blue-600'],
                            '#dc2626' => ['label' => 'Kırmızı', 'bg' => 'bg-red-600'],
                            '#d97706' => ['label' => 'Turuncu', 'bg' => 'bg-amber-600'],
                            '#0891b2' => ['label' => 'Camgöbeği', 'bg' => 'bg-cyan-600'],
                            '#be185d' => ['label' => 'Pembe', 'bg' => 'bg-pink-700'],
                            '#374151' => ['label' => 'Koyu Gri', 'bg' => 'bg-gray-700'],
                        ];
                    @endphp
                    <div class="flex flex-wrap gap-3">
                        @foreach($colors as $hex => $info)
                        <label class="cursor-pointer">
                            <input type="radio" wire:model.live="theme_color" value="{{ $hex }}" class="sr-only">
                            <div class="w-10 h-10 rounded-xl {{ $info['bg'] }} flex items-center justify-center transition-all duration-200 ring-offset-2
                                {{ $theme_color === $hex ? 'ring-4 ring-purple-500 scale-110' : 'hover:scale-105' }}">
                                @if($theme_color === $hex)
                                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                                @endif
                            </div>
                            <p class="text-xs text-center text-gray-500 mt-1">{{ $info['label'] }}</p>
                        </label>
                        @endforeach
                    </div>

                    {{-- Önizleme --}}
                    <div class="mt-4 rounded-xl overflow-hidden border border-gray-200">
                        <div class="p-4 text-white text-sm font-medium" style="background-color: {{ $theme_color }}">
                            <div class="flex items-center gap-2">
                                @if($current_logo)
                                    <img src="{{ Storage::url($current_logo) }}" alt="Logo" class="h-8 w-8 object-contain rounded-lg bg-white/20 p-1">
                                @else
                                    <div class="w-8 h-8 bg-white/20 rounded-lg flex items-center justify-center text-xs font-bold">K</div>
                                @endif
                                <span>{{ $salon_name ?: 'Salon Adı' }}</span>
                            </div>
                        </div>
                        <div class="p-3 bg-gray-50 text-xs text-gray-500">Müşteri sayfası önizlemesi</div>
                    </div>
                </div>

                {{-- Logo Yükleme --}}
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-3">Logo</label>

                    @if($current_logo)
                    <div class="flex items-center gap-3 mb-4 p-3 bg-gray-50 rounded-xl border border-gray-200">
                        <img src="{{ Storage::url($current_logo) }}" alt="Mevcut Logo" class="h-16 w-16 object-contain rounded-lg bg-white p-1 border">
                        <div class="flex-1">
                            <p class="text-sm font-medium text-gray-700">Mevcut logo</p>
                            <button type="button" wire:click="removeLogo" class="text-xs text-red-500 hover:underline mt-1">Logoyu kaldır</button>
                        </div>
                    </div>
                    @endif

                    <div class="border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:border-purple-400 transition cursor-pointer"
                         onclick="document.getElementById('logo-input').click()">
                        @if($logo)
                            <img src="{{ $logo->temporaryUrl() }}" class="h-20 object-contain mx-auto mb-2 rounded-lg">
                            <p class="text-sm text-purple-600 font-medium">{{ $logo->getClientOriginalName() }}</p>
                            <p class="text-xs text-gray-400 mt-1">Kaydet'e basarak yükleyin</p>
                        @else
                            <svg class="w-10 h-10 text-gray-300 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-sm text-gray-500">PNG, JPG — max 2MB</p>
                            <p class="text-xs text-gray-400 mt-1">Tıklayın veya sürükleyin</p>
                        @endif
                    </div>
                    <input id="logo-input" type="file" wire:model="logo" accept="image/*" class="hidden">
                    @error('logo') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                </div>
            </div>
        </div>

        {{-- Çalışma Saatleri --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold mb-4 flex items-center gap-2">
                <div class="w-7 h-7 bg-blue-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                Çalışma Saatleri
            </h2>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Açılış Saati</label>
                    <input type="time" wire:model="working_hours_start" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Kapanış Saati</label>
                    <input type="time" wire:model="working_hours_end" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Randevu Aralığı</label>
                    <select wire:model="slot_interval" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                        <option value="15">15 dakika</option>
                        <option value="30">30 dakika</option>
                        <option value="60">60 dakika</option>
                    </select>
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2">Çalışma Günleri</label>
                <div class="flex flex-wrap gap-3">
                    @php $dayNames = [1 => 'Pazartesi', 2 => 'Salı', 3 => 'Çarşamba', 4 => 'Perşembe', 5 => 'Cuma', 6 => 'Cumartesi', 7 => 'Pazar']; @endphp
                    @foreach($dayNames as $num => $name)
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="working_days" value="{{ $num }}" class="rounded text-purple-600">
                            <span class="text-sm">{{ $name }}</span>
                        </label>
                    @endforeach
                </div>
            </div>
        </div>

        {{-- WhatsApp --}}
        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6">
            <h2 class="text-lg font-semibold mb-1 flex items-center gap-2">
                <div class="w-7 h-7 bg-green-100 rounded-lg flex items-center justify-center">
                    <svg class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                </div>
                WhatsApp Bildirimi
            </h2>
            <p class="text-sm text-gray-500 mb-3">Değişkenler: {isim}, {tarih}, {islem}, {personel}</p>
            <textarea wire:model="whatsapp_message" rows="3" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-purple-500 focus:border-transparent"></textarea>
        </div>

        <div>
            <button type="submit" class="bg-purple-600 text-white px-8 py-2.5 rounded-xl hover:bg-purple-700 font-medium shadow-lg shadow-purple-200">
                Kaydet
            </button>
        </div>
    </form>
</div>
