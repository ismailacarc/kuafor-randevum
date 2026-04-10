<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Setting;

class Ayarlar extends Component
{
    use WithFileUploads;

    public string $salon_name = '';
    public string $phone = '';
    public string $address = '';
    public string $working_hours_start = '09:00';
    public string $working_hours_end = '21:00';
    public array $working_days = [1, 2, 3, 4, 5, 6];
    public string $slot_interval = '30';
    public string $whatsapp_message = '';

    // Tema
    public string $theme_color = '#16a34a';
    public $logo = null; // yüklenen dosya
    public string $current_logo = '';

    public function mount()
    {
        $this->salon_name = Setting::get('salon_name', '');
        $this->phone = Setting::get('phone', '');
        $this->address = Setting::get('address', '');
        $this->working_hours_start = Setting::get('working_hours_start', '09:00');
        $this->working_hours_end = Setting::get('working_hours_end', '21:00');
        $this->working_days = json_decode(Setting::get('working_days', '[1,2,3,4,5,6]'), true);
        $this->slot_interval = Setting::get('slot_interval', '30');
        $this->whatsapp_message = Setting::get('whatsapp_message', 'Merhaba {isim}, {tarih} tarihli randevunuz onaylanmıştır.');
        $this->theme_color = Setting::get('theme_color', '#16a34a');
        $this->current_logo = Setting::get('logo', '');
    }

    public function save()
    {
        $this->validate([
            'logo' => 'nullable|image|max:2048',
        ]);

        if ($this->logo) {
            $path = $this->logo->store('logos', 'public');
            Setting::set('logo', $path);
            $this->current_logo = $path;
            $this->logo = null;
        }

        Setting::set('salon_name', $this->salon_name);
        Setting::set('phone', $this->phone);
        Setting::set('address', $this->address);
        Setting::set('working_hours_start', $this->working_hours_start);
        Setting::set('working_hours_end', $this->working_hours_end);
        Setting::set('working_days', json_encode($this->working_days));
        Setting::set('slot_interval', $this->slot_interval);
        Setting::set('whatsapp_message', $this->whatsapp_message);
        Setting::set('theme_color', $this->theme_color);

        session()->flash('success', 'Ayarlar kaydedildi.');
    }

    public function removeLogo()
    {
        Setting::set('logo', '');
        $this->current_logo = '';
    }

    public function render()
    {
        return view('livewire.admin.ayarlar')->layout('components.layouts.admin');
    }
}
