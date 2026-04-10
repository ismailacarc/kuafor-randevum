<div>
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Personel</h1>
            <p class="text-gray-500">Salon personelini yönetin</p>
        </div>
        <button wire:click="create" class="bg-purple-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-purple-700">+ Yeni personel</button>
    </div>

    @if($showForm)
    <div class="bg-white rounded-lg shadow p-6 mb-6">
        <h2 class="text-lg font-semibold mb-4">{{ $editingId ? 'Personel Düzenle' : 'Yeni Personel' }}</h2>
        <form wire:submit="save" class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Ad Soyad</label>
                <input type="text" wire:model="name" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Telefon</label>
                <input type="text" wire:model="phone" class="w-full border border-gray-300 rounded-lg px-3 py-2">
            </div>
            <div class="flex items-center gap-2 mt-6">
                <input type="checkbox" wire:model="is_active" id="staff_active" class="rounded">
                <label for="staff_active" class="text-sm text-gray-700">Aktif</label>
            </div>
            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="bg-purple-600 text-white px-6 py-2 rounded-lg hover:bg-purple-700">Kaydet</button>
                <button type="button" wire:click="$set('showForm', false)" class="bg-gray-200 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-300">İptal</button>
            </div>
        </form>
    </div>
    @endif

    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Ad Soyad</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Telefon</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Durum</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">İşlem</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                @forelse($staffList as $staff)
                <tr>
                    <td class="px-6 py-4 font-medium text-gray-900">{{ $staff->name }}</td>
                    <td class="px-6 py-4 text-sm text-gray-500">{{ $staff->phone ?? '—' }}</td>
                    <td class="px-6 py-4">
                        <span class="{{ $staff->is_active ? 'text-green-600' : 'text-red-600' }} text-sm font-medium">
                            {{ $staff->is_active ? 'Aktif' : 'Pasif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <button wire:click="edit({{ $staff->id }})" class="text-blue-600 hover:underline text-sm mr-2">Düzenle</button>
                        <button wire:click="delete({{ $staff->id }})" wire:confirm="Bu personeli silmek istediğinize emin misiniz?" class="text-red-600 hover:underline text-sm">Sil</button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" class="px-6 py-8 text-center text-gray-500">Henüz personel eklenmemiş</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
