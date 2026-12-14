<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Refund;
use App\Models\Expense;
use App\Models\PosSetting;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $period = $request->input('period', 'today');

        $from = $request->input('from');
        $to = $request->input('to');

        switch ($period) {
            case 'today':
                $from = now()->format('Y-m-d');
                $to = now()->format('Y-m-d');
                break;

            case 'last_7_days':
                $from = now()->subDays(6)->format('Y-m-d');
                $to = now()->format('Y-m-d');
                break;

            case 'this_month':
                $from = now()->startOfMonth()->format('Y-m-d');
                $to = now()->format('Y-m-d');
                break;

            case 'this_year':
                $from = now()->startOfYear()->format('Y-m-d');
                $to = now()->format('Y-m-d');
                break;

            case 'all':
                $from = null;
                $to = null;
                break;
        }

        $filterByDate = function ($query) use ($from, $to) {
            return $query->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('created_at', [
                    $from . ' 00:00:00',
                    $to . ' 23:59:59',
                ]);
            });
        };

        $transactions = $filterByDate(
            Transaction::with('refunds', 'user', 'items')
                ->whereIn('status', ['completed', 'refunded'])
        )
            ->latest()
            ->get();

        $itemsWithoutCostPrice = $transactions->sum(function ($transaction) {
            return $transaction->items
                ->whereNull('cost_price')
                ->count();
        });

        $refunds = $filterByDate(
            Refund::with('transaction.items')
        )->get();

        $totalRefunds = $refunds->sum('amount');
        $totalSales = $transactions->sum('total_amount') - $totalRefunds;

        // HPP transaksi berdasarkan tanggal transaksi.
        $totalCost = $transactions->sum(function ($transaction) {
            return $transaction->items->sum(function ($item) {
                if ($item->cost_price === null) {
                    return 0;
                }

                return (float) $item->cost_price * (int) $item->quantity;
            });
        });

        // HPP barang yang direfund dikurangkan pada tanggal refund.
        $refundedCost = $refunds->sum(function ($refund) {
            $items = $refund->transaction?->items ?? collect();

            return $items->sum(function ($item) {
                if ($item->cost_price === null) {
                    return 0;
                }

                return (float) $item->cost_price * (int) $item->quantity;
            });
        });

        $totalCost -= $refundedCost;

        // Pembelian stok tidak dimasukkan ke biaya operasional,
        // karena biaya barang terjual sudah dihitung melalui HPP.
        $expenses = Expense::query()
            ->when($from && $to, function ($query) use ($from, $to) {
                $query->whereBetween('expense_date', [$from, $to]);
            })
            ->where('category', '!=', 'Pembelian Stok')
            ->get();

        $totalExpenses = $expenses->sum('amount');
        $grossProfit = $totalSales - $totalCost;
        $netProfit = $grossProfit - $totalExpenses;

        $dailySales = collect();

        // Catat penjualan pada tanggal transaksi.
        foreach ($transactions as $transaction) {
            $date = $transaction->created_at->format('Y-m-d');

            $dailySales[$date] = ($dailySales[$date] ?? 0)
                + (float) $transaction->total_amount;
        }

        // Kurangi refund pada tanggal refund terjadi.
        foreach ($refunds as $refund) {
            $date = $refund->created_at->format('Y-m-d');

            $dailySales[$date] = ($dailySales[$date] ?? 0)
                - (float) $refund->amount;
        }

        $dailySales = $dailySales->sortKeys();

        $settings = PosSetting::firstOrCreate(
            ['id' => 1],
            ['store_name' => 'RUANG SEDUH']
        );

        return view('reports.index', compact(
            'transactions',
            'refunds',
            'expenses',
            'from',
            'to',
            'dailySales',
            'period',
            'totalRefunds',
            'totalSales',
            'totalCost',
            'totalExpenses',
            'grossProfit',
            'netProfit',
            'itemsWithoutCostPrice',
            'settings'
        ));
    }
}