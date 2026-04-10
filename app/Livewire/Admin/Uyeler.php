<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Customer;

class Uyeler extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $viewingCustomerId = null;

    // Müşteri ekleme/düzenleme
    public bool $showForm = false;
    public ?int $editingCustomerId = null;
    public string $customerName = '';
    public string $customerPhone = '';
    public string $customerNotes = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function viewHistory(int $id)
    {
        $this->viewingCustomerId = $this->viewingCustomerId === $id ? null : $id;
    }

    public function openCreateForm()
    {
        $this->reset(['editingCustomerId', 'customerName', 'customerPhone', 'customerNotes']);
        $this->showForm = true;
    }

    public function editCustomer(int $id)
    {
        $customer = Customer::findOrFail($id);
        $this->editingCustomerId = $customer->id;
        $this->customerName = $customer->name;
        $this->customerPhone = $customer->phone;
        $this->customerNotes = $customer->notes ?? '';
        $this->showForm = true;
    }

    public function saveCustomer()
    {
        $this->validate([
            'customerName' => 'required|string|max:255',
            'customerPhone' => 'required|string|max:20',
        ], [
            'customerName.required' => 'Müşteri adı zorunludur.',
            'customerPhone.required' => 'Telefon zorunludur.',
        ]);

        $data = [
            'name' => $this->customerName,
            'phone' => $this->customerPhone,
            'notes' => $this->customerNotes,
        ];

        if ($this->editingCustomerId) {
            Customer::findOrFail($this->editingCustomerId)->update($data);
        } else {
            Customer::create($data);
        }

        $this->showForm = false;
        $this->reset(['editingCustomerId', 'customerName', 'customerPhone', 'customerNotes']);
    }

    public function deleteCustomer(int $id)
    {
        Customer::findOrFail($id)->delete();
    }

    public function render()
    {
        $query = Customer::withCount('appointments');

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('phone', 'like', '%' . $this->search . '%');
            });
        }

        $customers = $query->orderBy('created_at', 'desc')->paginate(20);

        $customerHistory = null;
        if ($this->viewingCustomerId) {
            $customerHistory = Customer::with(['appointments' => function ($q) {
                $q->with('services', 'staff')->orderBy('appointment_date', 'desc');
            }])->find($this->viewingCustomerId);
        }

        return view('livewire.admin.uyeler', [
            'customers' => $customers,
            'customerHistory' => $customerHistory,
        ])->layout('components.layouts.admin');
    }
}
