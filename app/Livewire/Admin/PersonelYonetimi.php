<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Staff;

class PersonelYonetimi extends Component
{
    public bool $showForm = false;
    public ?int $editingId = null;
    public string $name = '';
    public string $phone = '';
    public bool $is_active = true;

    public function create()
    {
        $this->reset(['editingId', 'name', 'phone', 'is_active']);
        $this->is_active = true;
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        $staff = Staff::findOrFail($id);
        $this->editingId = $staff->id;
        $this->name = $staff->name;
        $this->phone = $staff->phone ?? '';
        $this->is_active = $staff->is_active;
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
        ]);

        $data = [
            'name' => $this->name,
            'phone' => $this->phone,
            'is_active' => $this->is_active,
        ];

        if ($this->editingId) {
            Staff::findOrFail($this->editingId)->update($data);
        } else {
            Staff::create($data);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'name', 'phone', 'is_active']);
    }

    public function delete(int $id)
    {
        Staff::findOrFail($id)->delete();
    }

    public function render()
    {
        return view('livewire.admin.personel-yonetimi', [
            'staffList' => Staff::orderBy('sort_order')->get(),
        ])->layout('components.layouts.admin');
    }
}
