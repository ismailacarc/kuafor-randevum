<div>
    <div class="flex justify-between items-start mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Gelir / Gider Takibi</h1>
            <p class="text-gray-500">Aylık gelir, gider ve kar/zarar analizi</p>
        </div>
        <div class="flex items-center gap-3">
            <input type="month" wire:model.live="filterMonth" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
            <button wire:click="openForm" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700 flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                Gider Ekle
            </button>
        </div>
    </div>

    {{-- Özet Kartları --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-green-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Toplam Gelir</p>
                    <p class="text-2xl font-bold text-green-600">{{ number_format($income, 0, ',', '.') }} ₺</p>
                </div>
                <div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Onaylanan randevulardan</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 border-red-500">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Toplam Gider</p>
                    <p class="text-2xl font-bold text-red-600">{{ number_format($expenseTotal, 0, ',', '.') }} ₺</p>
                </div>
                <div class="w-12 h-12 bg-red-100 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Tüm gider kalemleri</p>
        </div>
        <div class="bg-white rounded-xl shadow p-6 border-l-4 {{ $profit >= 0 ? 'border-purple-500' : 'border-orange-500' }}">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm text-gray-500">Net Kar / Zarar</p>
                    <p class="text-2xl font-bold {{ $profit >= 0 ? 'text-purple-600' : 'text-orange-600' }}">
                        {{ $profit >= 0 ? '+' : '' }}{{ number_format($profit, 0, ',', '.') }} ₺
                    </p>
                </div>
                <div class="w-12 h-12 {{ $profit >= 0 ? 'bg-purple-100' : 'bg-orange-100' }} rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 {{ $profit >= 0 ? 'text-purple-600' : 'text-orange-600' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                </div>
            </div>
            <p class="text-xs text-gray-400 mt-2">Gelir - Gider</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
        {{-- 6 Aylık Trend --}}
        <div class="lg:col-span-2 bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Son 6 Ay Trend</h2>
            <div class="space-y-3">
                @foreach($monthlyTrend as $m)
                <div>
                    <div class="flex justify-between text-sm mb-1">
                        <span class="text-gray-600">{{ $m['label'] }}</span>
                        <span class="{{ $m['profit'] >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                            {{ $m['profit'] >= 0 ? '+' : '' }}{{ number_format($m['profit'], 0, ',', '.') }} ₺
                        </span>
                    </div>
                    <div class="flex gap-1 h-5">
                        @php $maxVal = max(1, max(array_column($monthlyTrend, 'income')), max(array_column($monthlyTrend, 'expense'))); @endphp
                        <div class="bg-green-400 rounded-sm" style="width: {{ ($m['income'] / $maxVal) * 100 }}%"></div>
                        <div class="bg-red-400 rounded-sm" style="width: {{ ($m['expense'] / $maxVal) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="flex gap-4 mt-4 text-xs text-gray-500">
                <span class="flex items-center gap-1"><span class="w-3 h-3 bg-green-400 rounded-sm"></span> Gelir</span>
                <span class="flex items-center gap-1"><span class="w-3 h-3 bg-red-400 rounded-sm"></span> Gider</span>
            </div>
        </div>

        {{-- Kategori Dağılımı --}}
        <div class="bg-white rounded-xl shadow p-6">
            <h2 class="text-lg font-semibold mb-4">Gider Dağılımı</h2>
            @if(count($categoryTotals) > 0)
                @php $catMax = max(1, max($categoryTotals)); @endphp
                <div class="space-y-3">
                    @foreach($categoryTotals as $cat => $total)
                    <div>
                        <div class="flex justify-between text-sm mb-1">
                            <span class="text-gray-700">{{ $categories[$cat] ?? $cat }}</span>
                            <span class="font-medium text-gray-900">{{ number_format($total, 0, ',', '.') }} ₺</span>
                        </div>
                        <div class="w-full bg-gray-100 rounded-full h-2">
                            <div class="bg-gradient-to-r from-purple-500 to-indigo-500 h-2 rounded-full" style="width: {{ ($total / $catMax) * 100 }}%"></div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-gray-400 text-sm">Bu ay henüz gider kaydı yok</p>
            @endif
        </div>
    </div>

    {{-- Gider Formu --}}
    @if($showForm)
    <div class="bg-white rounded-xl shadow mb-6 p-6 border-l-4 border-purple-500">
        <h2 class="text-lg font-semibold mb-4">{{ $editingId ? 'Gider Düzenle' : 'Yeni Gider Ekle' }}</h2>
        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Başlık *</label>
                <input type="text" wire:model="title" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Ör: Elektrik faturası">
                @error('title') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label>
                <select wire:model="category" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                    @foreach($categories as $key => $label)
                        <option value="{{ $key }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tutar (₺) *</label>
                <input type="number" step="0.01" wire:model="amount" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('amount') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Tarih *</label>
                <input type="date" wire:model="expense_date" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm">
                @error('expense_date') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
            </div>
            <div class="lg:col-span-3">
                <label class="block text-sm font-medium text-gray-700 mb-1">Not</label>
                <input type="text" wire:model="note" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm" placeholder="Açıklama...">
            </div>
            <div class="flex items-end gap-2">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700 text-sm font-medium">Kaydet</button>
                <button type="button" wire:click="$set('showForm', false)" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-300 text-sm">İptal</button>
            </div>
        </form>
    </div>
    @endif

    {{-- Gider Listesi --}}
    <div class="bg-white rounded-xl shadow overflow-x-auto">
        <div class="px-6 py-4 border-b">
            <h2 class="text-lg font-semibold">Gider Kayıtları</h2>
        </div>
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Tarih</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Başlık</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Kategori</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Not</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">Tutar</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($expenses as $expense)
                <tr>
                    <td class="px-6 py-4 text-sm text-gray-900">{{ $expense->expense_date->format('d.m.Y') }}</td>
                    <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $expense->title }}</td>
                    <td class="px-6 py-4">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                            {{ $categories[$expense->category] ?? $expense->category }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $expense->note ?? '—' }}</td>
                    <td class="px-6 py-4 text-sm font-bold text-red-600 text-right">-{{ number_format($expense->amount, 0, ',', '.') }} ₺</td>
                    <td class="px-6 py-4 text-right">
                        <button wire:click="edit({{ $expense->id }})" class="text-blue-600 hover:underline text-sm mr-2">Düzenle</button>
                        <button wire:click="delete({{ $expense->id }})" wire:confirm="Bu gideri silmek istediğinize emin misiniz?" class="text-red-600 hover:underline text-sm">Sil</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-8 text-center text-gray-400">Bu ay henüz gider kaydı eklenmemiş</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div class="p-4">
            {{ $expenses->links() }}
        </div>
    </div>
</div>
