<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Expense;
use App\Models\Appointment;
use Carbon\Carbon;

class GelirGider extends Component
{
    use WithPagination;

    public string $period = 'month'; // month, week, year
    public string $filterMonth = '';

    // Gider formu
    public bool $showForm = false;
    public ?int $editingId = null;
    public string $title = '';
    public string $category = 'malzeme';
    public float $amount = 0;
    public string $expense_date = '';
    public string $note = '';

    public function mount()
    {
        $this->filterMonth = Carbon::now()->format('Y-m');
        $this->expense_date = Carbon::today()->format('Y-m-d');
    }

    public function openForm()
    {
        $this->reset(['editingId', 'title', 'category', 'amount', 'note']);
        $this->expense_date = Carbon::today()->format('Y-m-d');
        $this->category = 'malzeme';
        $this->showForm = true;
    }

    public function edit(int $id)
    {
        $expense = Expense::findOrFail($id);
        $this->editingId = $expense->id;
        $this->title = $expense->title;
        $this->category = $expense->category;
        $this->amount = $expense->amount;
        $this->expense_date = $expense->expense_date->format('Y-m-d');
        $this->note = $expense->note ?? '';
        $this->showForm = true;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'amount' => 'required|numeric|min:0.01',
            'expense_date' => 'required|date',
        ]);

        $data = [
            'title' => $this->title,
            'category' => $this->category,
            'amount' => $this->amount,
            'expense_date' => $this->expense_date,
            'note' => $this->note,
        ];

        if ($this->editingId) {
            Expense::findOrFail($this->editingId)->update($data);
        } else {
            Expense::create($data);
        }

        $this->showForm = false;
        $this->reset(['editingId', 'title', 'category', 'amount', 'note']);
    }

    public function delete(int $id)
    {
        Expense::findOrFail($id)->delete();
    }

    public function render()
    {
        $startDate = Carbon::parse($this->filterMonth . '-01')->startOfMonth();
        $endDate = $startDate->copy()->endOfMonth();

        // Gelirler (onaylanmış randevulardan)
        $income = Appointment::where('status', 'onaylandi')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->sum('total_price');

        // Giderler
        $expenseTotal = Expense::whereBetween('expense_date', [$startDate, $endDate])->sum('amount');

        // Kar/Zarar
        $profit = $income - $expenseTotal;

        // Kategori bazlı giderler
        $categoryTotals = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->selectRaw('category, SUM(amount) as total')
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        // Son 6 ay trend
        $monthlyTrend = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = Carbon::now()->subMonths($i);
            $mStart = $m->copy()->startOfMonth();
            $mEnd = $m->copy()->endOfMonth();

            $mIncome = Appointment::where('status', 'onaylandi')
                ->whereBetween('appointment_date', [$mStart, $mEnd])
                ->sum('total_price');
            $mExpense = Expense::whereBetween('expense_date', [$mStart, $mEnd])->sum('amount');

            $monthlyTrend[] = [
                'label' => $m->translatedFormat('M Y'),
                'income' => $mIncome,
                'expense' => $mExpense,
                'profit' => $mIncome - $mExpense,
            ];
        }

        $expenses = Expense::whereBetween('expense_date', [$startDate, $endDate])
            ->orderBy('expense_date', 'desc')
            ->paginate(15);

        $categories = [
            'kira' => 'Kira',
            'fatura' => 'Fatura',
            'malzeme' => 'Malzeme',
            'maas' => 'Maaş',
            'bakim' => 'Bakım/Onarım',
            'diger' => 'Diğer',
        ];

        return view('livewire.admin.gelir-gider', [
            'income' => $income,
            'expenseTotal' => $expenseTotal,
            'profit' => $profit,
            'categoryTotals' => $categoryTotals,
            'monthlyTrend' => $monthlyTrend,
            'expenses' => $expenses,
            'categories' => $categories,
        ])->layout('components.layouts.admin');
    }
}
