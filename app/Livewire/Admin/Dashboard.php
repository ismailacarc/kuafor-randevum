<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Customer;
use App\Models\Service;
use App\Models\Staff;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class Dashboard extends Component
{
    public function render()
    {
        $today = Carbon::today();
        $weekStart = Carbon::now()->startOfWeek();
        $monthStart = Carbon::now()->startOfMonth();
        $lastMonthStart = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Randevu sayıları
        $todayAppointments = Appointment::whereDate('appointment_date', $today)->where('status', '!=', 'iptal')->count();
        $weekAppointments = Appointment::where('appointment_date', '>=', $weekStart)->where('status', '!=', 'iptal')->count();
        $monthAppointments = Appointment::where('appointment_date', '>=', $monthStart)->where('status', '!=', 'iptal')->count();

        // Satış verileri
        $todaySales = Appointment::whereDate('appointment_date', $today)->where('status', 'onaylandi')->sum('total_price');
        $weekSales = Appointment::where('appointment_date', '>=', $weekStart)->where('status', 'onaylandi')->sum('total_price');
        $monthSales = Appointment::where('appointment_date', '>=', $monthStart)->where('status', 'onaylandi')->sum('total_price');
        $lastMonthSales = Appointment::whereBetween('appointment_date', [$lastMonthStart, $lastMonthEnd])->where('status', 'onaylandi')->sum('total_price');

        // Büyüme oranı
        $growthRate = $lastMonthSales > 0 ? round((($monthSales - $lastMonthSales) / $lastMonthSales) * 100, 1) : 0;

        // Bekleyen randevular
        $pendingCount = Appointment::where('status', 'bekliyor')->count();

        // Bugünün programı
        $todaySchedule = Appointment::with(['customer', 'services', 'staff'])
            ->whereDate('appointment_date', $today)
            ->where('status', '!=', 'iptal')
            ->orderBy('appointment_date')
            ->get();

        // Toplam müşteri sayısı
        $totalCustomers = Customer::count();
        $newCustomersThisMonth = Customer::where('created_at', '>=', $monthStart)->count();

        // Aktif hizmet sayısı
        $activeServices = Service::where('is_active', true)->count();

        // Aktif personel
        $activeStaff = Staff::where('is_active', true)->count();

        // En popüler hizmetler (bu ay)
        $popularServices = DB::table('appointment_services')
            ->join('appointments', 'appointments.id', '=', 'appointment_services.appointment_id')
            ->join('services', 'services.id', '=', 'appointment_services.service_id')
            ->where('appointments.status', '!=', 'iptal')
            ->where('appointments.appointment_date', '>=', $monthStart)
            ->select('services.name', DB::raw('COUNT(*) as count'), DB::raw('SUM(appointment_services.price) as revenue'))
            ->groupBy('services.name')
            ->orderByDesc('count')
            ->limit(5)
            ->get();

        // Son 7 gün gelir grafiği verisi
        $last7Days = collect();
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $daySales = Appointment::whereDate('appointment_date', $date)
                ->where('status', 'onaylandi')
                ->sum('total_price');
            $dayCount = Appointment::whereDate('appointment_date', $date)
                ->where('status', '!=', 'iptal')
                ->count();
            $last7Days->push([
                'date' => $date->translatedFormat('D'),
                'fullDate' => $date->format('d.m'),
                'sales' => $daySales,
                'count' => $dayCount,
            ]);
        }
        $maxDaySales = max($last7Days->max('sales'), 1);

        // Son randevular
        $recentAppointments = Appointment::with(['customer', 'services', 'staff'])
            ->orderBy('appointment_date', 'desc')
            ->limit(8)
            ->get();

        // === HIZLI BAKIŞ WIDGETlari ===

        // Bugün boş saatler
        $workStart = \App\Models\Setting::get('working_hours_start', '09:00');
        $workEnd   = \App\Models\Setting::get('working_hours_end', '21:00');
        $interval  = (int) \App\Models\Setting::get('slot_interval', 30);
        $allSlots = [];
        $cur = Carbon::parse($today->format('Y-m-d') . ' ' . $workStart);
        $end = Carbon::parse($today->format('Y-m-d') . ' ' . $workEnd);
        while ($cur < $end) { $allSlots[] = $cur->format('H:i'); $cur->addMinutes($interval); }
        $bookedTimes = Appointment::whereDate('appointment_date', $today)
            ->where('status', '!=', 'iptal')
            ->pluck('appointment_date')
            ->map(fn($d) => Carbon::parse($d)->format('H:i'))
            ->toArray();
        $freeSlots = array_values(array_filter($allSlots, fn($s) => !in_array($s, $bookedTimes)));
        $freeSlotCount = count($freeSlots);
        $nextFreeSlot = count($freeSlots) > 0 ? $freeSlots[0] : null;
        // Şu andan sonraki ilk boş slot
        $now = Carbon::now()->format('H:i');
        $nextFreeFromNow = collect($freeSlots)->first(fn($s) => $s >= $now);

        // Ortalama sepet tutarı (bu ay)
        $monthCount = Appointment::where('appointment_date', '>=', $monthStart)->where('status', 'onaylandi')->count();
        $avgBasket = $monthCount > 0 ? round($monthSales / $monthCount) : 0;

        // İptal oranı (bu ay)
        $totalThisMonth = Appointment::where('appointment_date', '>=', $monthStart)->count();
        $cancelledThisMonth = Appointment::where('appointment_date', '>=', $monthStart)->where('status', 'iptal')->count();
        $cancelRate = $totalThisMonth > 0 ? round(($cancelledThisMonth / $totalThisMonth) * 100) : 0;

        // Bugün beklenen ciro (iptal olmayan tüm randevular)
        $expectedToday = Appointment::whereDate('appointment_date', $today)->where('status', '!=', 'iptal')->sum('total_price');

        // En sadık müşteri (bu ay en fazla randevu)
        $topCustomer = DB::table('appointments')
            ->join('customers', 'customers.id', '=', 'appointments.customer_id')
            ->where('appointments.appointment_date', '>=', $monthStart)
            ->where('appointments.status', '!=', 'iptal')
            ->select('customers.name', DB::raw('COUNT(*) as cnt'), DB::raw('SUM(appointments.total_price) as total'))
            ->groupBy('customers.id', 'customers.name')
            ->orderByDesc('cnt')
            ->first();

        return view('livewire.admin.dashboard', [
            'todayAppointments' => $todayAppointments,
            'weekAppointments' => $weekAppointments,
            'monthAppointments' => $monthAppointments,
            'todaySales' => $todaySales,
            'weekSales' => $weekSales,
            'monthSales' => $monthSales,
            'growthRate' => $growthRate,
            'pendingCount' => $pendingCount,
            'todaySchedule' => $todaySchedule,
            'totalCustomers' => $totalCustomers,
            'newCustomersThisMonth' => $newCustomersThisMonth,
            'activeServices' => $activeServices,
            'activeStaff' => $activeStaff,
            'popularServices' => $popularServices,
            'last7Days' => $last7Days,
            'maxDaySales' => $maxDaySales,
            'recentAppointments' => $recentAppointments,
            'freeSlotCount' => $freeSlotCount,
            'nextFreeFromNow' => $nextFreeFromNow,
            'avgBasket' => $avgBasket,
            'cancelRate' => $cancelRate,
            'expectedToday' => $expectedToday,
            'topCustomer' => $topCustomer,
        ])->layout('components.layouts.admin');
    }
}
