<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;

class DashboardController extends Controller
{
    public function index()
    {
        $todaySales = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_amount');

        $todayTransactions = Transaction::whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        $topProducts = TransactionItem::whereHas('transaction', function ($query) {
                $query->where('status', 'completed')
                    ->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
            })
            ->select('product_id')
            ->selectRaw('SUM(quantity) as total_qty')
            ->groupBy('product_id')
            ->orderByDesc('total_qty')
            ->with('product')
            ->take(5)
            ->get();

        // PRODUK YANG STOKNYA SUDAH MENCAPAI BATAS MINIMUM
        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->get();

        // DATA GRAFIK PENJUALAN 7 HARI TERAKHIR
        $salesChart = collect(range(6, 0))->map(function ($day) {
            $date = now()->subDays($day);

            $sales = Transaction::whereDate('created_at', $date)
                ->where('status', 'completed')
                ->sum('total_amount');

            return [
                'label' => $date->translatedFormat('d M'),
                'sales' => (float) $sales,
            ];
        });

        return view('dashboard', compact(
            'todaySales',
            'todayTransactions',
            'topProducts',
            'salesChart',
            'lowStockProducts'
        ));
    }
}