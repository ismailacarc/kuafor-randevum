<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Appointment;
use App\Models\Staff;
use Carbon\Carbon;

class Takvim extends Component
{
    public string $view = 'week';
    public string $currentDate = '';
    public int $staffFilter = 0;

    public function mount()
    {
        $this->currentDate = Carbon::today()->format('Y-m-d');
    }

    public function previousWeek()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->subWeek()->format('Y-m-d');
    }

    public function nextWeek()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->addWeek()->format('Y-m-d');
    }

    public function previousDay()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->subDay()->format('Y-m-d');
    }

    public function nextDay()
    {
        $this->currentDate = Carbon::parse($this->currentDate)->addDay()->format('Y-m-d');
    }

    public function goToToday()
    {
        $this->currentDate = Carbon::today()->format('Y-m-d');
    }

    public function render()
    {
        $date = Carbon::parse($this->currentDate);
        $staff = Staff::where('is_active', true)->orderBy('sort_order')->get();

        if ($this->view === 'week') {
            $weekStart = $date->copy()->startOfWeek();
            $weekEnd = $date->copy()->endOfWeek();
            $days = [];
            for ($d = $weekStart->copy(); $d <= $weekEnd; $d->addDay()) {
                $days[] = $d->copy();
            }

            $query = Appointment::with(['customer', 'services', 'staff'])
                ->whereBetween('appointment_date', [$weekStart, $weekEnd->endOfDay()])
                ->where('status', '!=', 'iptal');

            if ($this->staffFilter > 0) {
                $query->where('staff_id', $this->staffFilter);
            }

            $appointments = $query->orderBy('appointment_date')->get();
        } else {
            $days = [$date->copy()];

            $query = Appointment::with(['customer', 'services', 'staff'])
                ->whereDate('appointment_date', $date)
                ->where('status', '!=', 'iptal');

            if ($this->staffFilter > 0) {
                $query->where('staff_id', $this->staffFilter);
            }

            $appointments = $query->orderBy('appointment_date')->get();
        }

        $hours = [];
        for ($h = 9; $h <= 21; $h++) {
            $hours[] = sprintf('%02d:00', $h);
        }

        return view('livewire.admin.takvim', [
            'days' => $days,
            'appointments' => $appointments,
            'hours' => $hours,
            'staff' => $staff,
        ])->layout('components.layouts.admin');
    }
}
