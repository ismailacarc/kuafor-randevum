<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Üyeler</h1>
            <p class="text-gray-500">Müşteri listesi ve randevu geçmişi</p>
        </div>
        <button wire:click="openCreateForm" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700 flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            Yeni Müşteri
        </button>
    </div>

    {{-- Müşteri Ekleme/Düzenleme Formu --}}
    @if($showForm)
    <div class="bg-white rounded-lg shadow mb-6 p-6 border-l-4 border-purple-500">
        <h2 class="text-lg font-semibold mb-4">{{ $editingCustomerId ? 'Müşteri Düzenle' : 'Yeni Müşteri Ekle' }}</h2>
        <form wire:submit="saveCustomer" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ad Soyad *</label>
                <input type="text" wire:model="customerName" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Ad Soyad">
                @error('customerName') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telefon *</label>
                <input type="tel" wire:model="customerPhone" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="05XX XXX XX XX">
                @error('customerPhone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Notlar</label>
                <input type="text" wire:model="customerNotes" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Müşteri notu...">
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 text-sm font-medium">
                    {{ $editingCustomerId ? 'Güncelle' : 'Kaydet' }}
                </button>
                <button type="button" wire:click="$set('showForm', false)" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300 text-sm">İptal</button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow mb-6 p-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="İsim veya telefon ile ara..." class="w-full md:w-1/3 border border-gray-300 rounded-lg px-3 py-2 text-sm">
    </div>

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ad Soyad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Toplam Randevu</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Notlar</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($customers as $customer)
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $customer->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->phone }}</td>
                    <td class="px-6 py-4 text-sm text-gray-900">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                            {{ $customer->appointments_count }} randevu
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $customer->notes ?? '—' }}</td>
                    <td class="px-6 py-4 text-right space-x-2">
                        <button wire:click="viewHistory({{ $customer->id }})" class="text-blue-600 hover:underline text-sm">
                            {{ $viewingCustomerId === $customer->id ? 'Gizle' : 'Geçmiş' }}
                        </button>
                        <button wire:click="editCustomer({{ $customer->id }})" class="text-gray-600 hover:underline text-sm">Düzenle</button>
                        <button wire:click="deleteCustomer({{ $customer->id }})" wire:confirm="Bu müşteriyi ve tüm randevularını silmek istediğinize emin misiniz?" class="text-red-600 hover:underline text-sm">Sil</button>
                    </td>
                </tr>
                @if($viewingCustomerId === $customer->id && $customerHistory)
                <tr>
                    <td colspan="5" class="px-6 py-4 bg-gray-50">
                        <h3 class="font-semibold mb-3">{{ $customerHistory->name }} - Randevu Geçmişi</h3>
                        @if($customerHistory->appointments->count() > 0)
                        <table class="w-full text-sm">
                            <thead>
                                <tr class="border-b">
                                    <th class="py-2 text-left text-gray-500">Tarih</th>
                                    <th class="py-2 text-left text-gray-500">İşlemler</th>
                                    <th class="py-2 text-left text-gray-500">Personel</th>
                                    <th class="py-2 text-left text-gray-500">Tutar</th>
                                    <th class="py-2 text-left text-gray-500">Durum</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($customerHistory->appointments as $apt)
                                <tr class="border-b">
                                    <td class="py-2">{{ $apt->appointment_date->format('d.m.Y H:i') }}</td>
                                    <td class="py-2">{{ $apt->services->pluck('name')->join(', ') }}</td>
                                    <td class="py-2">{{ $apt->staff?->name ?? 'Genel' }}</td>
                                    <td class="py-2">{{ number_format($apt->total_price, 0, ',', '.') }} ₺</td>
                                    <td class="py-2">
                                        @if($apt->status === 'onaylandi')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">Onaylı</span>
                                        @elseif($apt->status === 'bekliyor')
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">Bekliyor</span>
                                        @else
                                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">İptal</span>
                                        @endif
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        @else
                            <p class="text-gray-500">Henüz randevu geçmişi yok</p>
                        @endif
                    </td>
                </tr>
                @endif
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-8 text-center text-gray-500">Müşteri bulunamadı</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $customers->links() }}
        </div>
    </div>
</div>
