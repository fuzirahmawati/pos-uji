<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index()
    {
        $expenses = Expense::with('user')
            ->orderByDesc('expense_date')
            ->orderByDesc('id')
            ->paginate(15);

        return view('expenses.index', compact('expenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $validated['user_id'] = $request->user()->id;

        $expense = Expense::create($validated);

        ActivityLogger::record(
            'created',
            'expenses',
            'Menambahkan pengeluaran: ' . $expense->description,
            $expense,
            [
                'category' => $expense->category,
                'description' => $expense->description,
                'amount' => $expense->amount,
                'expense_date' => $expense->expense_date,
            ]
        );

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil ditambahkan.');
    }

    public function show(Expense $expense)
    {
        return redirect()->route('expenses.edit', $expense);
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $oldData = [
            'category' => $expense->category,
            'description' => $expense->description,
            'amount' => $expense->amount,
            'expense_date' => $expense->expense_date,
        ];

        $validated = $request->validate([
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'expense_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $expense->update($validated);

        ActivityLogger::record(
            'updated',
            'expenses',
            'Memperbarui pengeluaran: ' . $expense->description,
            $expense,
            [
                'before' => $oldData,
                'after' => [
                    'category' => $expense->category,
                    'description' => $expense->description,
                    'amount' => $expense->amount,
                    'expense_date' => $expense->expense_date,
                ],
            ]
        );

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil diperbarui.');
    }

    public function destroy(Expense $expense)
    {
        $expenseData = [
            'expense_id' => $expense->id,
            'category' => $expense->category,
            'description' => $expense->description,
            'amount' => $expense->amount,
            'expense_date' => $expense->expense_date,
        ];

        $expense->delete();

        ActivityLogger::record(
            'deleted',
            'expenses',
            'Menghapus pengeluaran: ' . $expenseData['description'],
            null,
            $expenseData
        );

        return redirect()
            ->route('expenses.index')
            ->with('success', 'Pengeluaran berhasil dihapus.');
    }
}