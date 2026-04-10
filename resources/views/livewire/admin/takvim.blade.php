<div>
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Takvim</h1>
        <div class="flex items-center gap-3">
            <select wire:model.live="staffFilter" class="border border-gray-300 rounded-lg px-3 py-2 text-sm">
                <option value="0">Tüm Personel</option>
                @foreach($staff as $s)
                    <option value="{{ $s->id }}">{{ $s->name }}</option>
                @endforeach
            </select>
            <div class="flex bg-white rounded-lg shadow">
                <button wire:click="$set('view', 'day')" class="px-4 py-2 text-sm rounded-l-lg {{ $view === 'day' ? 'bg-purple-600 text-white' : 'text-gray-700 hover:bg-gray-50' }}">Gün</button>
                <button wire:click="$set('view', 'week')" class="px-4 py-2 text-sm rounded-r-lg {{ $view === 'week' ? 'bg-purple-600 text-white' : 'text-gray-700 hover:bg-gray-50' }}">Hafta</button>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow">
        <div class="flex items-center justify-between p-4 border-b">
            <div class="flex items-center gap-2">
                @if($view === 'week')
                    <button wire:click="previousWeek" class="p-2 hover:bg-gray-100 rounded">&larr;</button>
                    <span class="font-medium">
                        {{ \Carbon\Carbon::parse($currentDate)->startOfWeek()->format('d M') }} - {{ \Carbon\Carbon::parse($currentDate)->endOfWeek()->format('d M Y') }}
                    </span>
                    <button wire:click="nextWeek" class="p-2 hover:bg-gray-100 rounded">&rarr;</button>
                @else
                    <button wire:click="previousDay" class="p-2 hover:bg-gray-100 rounded">&larr;</button>
                    <span class="font-medium">{{ \Carbon\Carbon::parse($currentDate)->translatedFormat('d F Y, l') }}</span>
                    <button wire:click="nextDay" class="p-2 hover:bg-gray-100 rounded">&rarr;</button>
                @endif
            </div>
            <button wire:click="goToToday" class="px-3 py-1 text-sm bg-gray-100 rounded hover:bg-gray-200">Bugün</button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse">
                <thead>
                    <tr>
                        <th class="w-20 p-2 text-xs text-gray-500 border-r bg-gray-50">Saat</th>
                        @foreach($days as $day)
                            <th class="p-2 text-sm border-r {{ $day->isToday() ? 'bg-purple-50 text-purple-700' : 'bg-gray-50 text-gray-700' }}">
                                <div>{{ $day->translatedFormat('D') }}</div>
                                <div class="text-lg font-bold">{{ $day->format('d') }}</div>
                            </th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($hours as $hour)
                        <tr class="border-t">
                            <td class="p-2 text-xs text-gray-400 border-r text-center align-top">{{ $hour }}</td>
                            @foreach($days as $day)
                                <td class="p-1 border-r min-h-[60px] align-top {{ $day->isToday() ? 'bg-purple-50/30' : '' }}">
                                    @php
                                        $hourAppointments = $appointments->filter(function($a) use ($day, $hour) {
                                            return $a->appointment_date->format('Y-m-d') === $day->format('Y-m-d')
                                                && $a->appointment_date->format('H:00') === $hour;
                                        });
                                    @endphp
                                    @foreach($hourAppointments as $apt)
                                        <div class="text-xs p-1 mb-1 rounded {{ $apt->status === 'onaylandi' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                            <div class="font-medium">{{ $apt->customer->name }}</div>
                                            <div>{{ $apt->appointment_date->format('H:i') }} - {{ $apt->services->pluck('name')->join(', ') }}</div>
                                            @if($apt->staff)
                                                <div class="text-gray-500">{{ $apt->staff->name }}</div>
                                            @endif
                                        </div>
                                    @endforeach
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
