<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Support\ActivityLogger;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CustomerController extends Controller
{
    public function index()
    {
        $customers = Customer::latest()->paginate(10);

        return view('customers.index', compact('customers'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
        ]);

        $customer = Customer::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'] ?? null,
            'is_member' => false,
            'points_balance' => 0,
        ]);

        ActivityLogger::record(
            'created',
            'customers',
            'Menambahkan pelanggan: ' . $customer->name,
            $customer,
            [
                'name' => $customer->name,
                'phone' => $customer->phone,
            ]
        );

        return redirect()
            ->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $customer = Customer::findOrFail($id);

        $histories = $customer->pointHistories()
            ->latest()
            ->paginate(15);

        return view('customers.show', compact(
            'customer',
            'histories'
        ));
    }

    public function edit(string $id)
    {
        $customer = Customer::findOrFail($id);

        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, string $id)
    {
        $customer = Customer::findOrFail($id);

        $oldData = [
            'name' => $customer->name,
            'phone' => $customer->phone,
        ];

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'phone' => ['nullable', 'string', 'max:20'],
        ], [
            'name.required' => 'Nama pelanggan wajib diisi.',
            'name.max' => 'Nama pelanggan maksimal 100 karakter.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
        ]);

        $customer->update($validated);

        ActivityLogger::record(
            'updated',
            'customers',
            'Memperbarui data pelanggan: ' . $customer->name,
            $customer,
            [
                'before' => $oldData,
                'after' => [
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                ],
            ]
        );

        return redirect()
            ->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function activateMember(string $id)
    {
        return DB::transaction(function () use ($id) {
            $customer = Customer::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($customer->is_member) {
                return redirect()
                    ->route('customers.index')
                    ->with('error', 'Pelanggan sudah menjadi Member.');
            }

            do {
                $memberNumber = 'RS-' . strtoupper(Str::random(8));
            } while (
                Customer::where('member_number', $memberNumber)->exists()
            );

            $customer->update([
                'member_number' => $memberNumber,
                'is_member' => true,
                'points_balance' => 0,
                'joined_at' => now(),
            ]);

            ActivityLogger::record(
                'activated_member',
                'customers',
                'Mengaktifkan membership pelanggan: ' . $customer->name,
                $customer,
                [
                    'name' => $customer->name,
                    'member_number' => $customer->member_number,
                ]
            );

            return redirect()
                ->route('customers.index')
                ->with('success', 'Pelanggan berhasil diaktifkan menjadi Member.');
        });
    }

    public function destroy(string $id)
    {
        return DB::transaction(function () use ($id) {

            $customer = Customer::whereKey($id)
                ->lockForUpdate()
                ->firstOrFail();

            // Cek riwayat transaksi pelanggan
            if ($customer->transactions()->exists()) {
                return redirect()
                    ->route('customers.index')
                    ->with(
                        'error',
                        'Pelanggan tidak dapat dihapus karena sudah memiliki riwayat transaksi.'
                    );
            }

            // Cek riwayat poin Membership
            if ($customer->pointHistories()->exists()) {
                return redirect()
                    ->route('customers.index')
                    ->with(
                        'error',
                        'Pelanggan tidak dapat dihapus karena masih memiliki riwayat poin Membership.'
                    );
            }

            $customerName = $customer->name;

            // Catat aktivitas sebelum pelanggan dihapus
            ActivityLogger::record(
                'deleted',
                'customers',
                'Menghapus pelanggan: ' . $customerName,
                $customer,
                [
                    'name' => $customer->name,
                    'phone' => $customer->phone,
                    'member_number' => $customer->member_number,
                    'is_member' => $customer->is_member,
                    'points_balance' => $customer->points_balance,
                ]
            );

            $customer->delete();

            return redirect()
                ->route('customers.index')
                ->with('success', 'Pelanggan berhasil dihapus.');

        });
    }
}