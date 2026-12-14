<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $role = strtolower(Auth::user()->role->name ?? '');

        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($role === 'kasir') {
            return redirect()->route('kasir.dashboard');
        }

        abort(403, 'Role tidak dikenali.');
    }

    public function admin()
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

        $lowStockProducts = Product::where('is_active', true)
            ->whereColumn('stock', '<=', 'minimum_stock')
            ->orderBy('stock')
            ->get();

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

        return view('admin.dashboard', compact(
            'todaySales',
            'todayTransactions',
            'topProducts',
            'salesChart',
            'lowStockProducts'
        ));
    }

    public function kasir()
    {
        $userId = Auth::id();

        $todaySales = Transaction::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->where('status', 'completed')
            ->sum('total_amount');

        $todayTransactions = Transaction::where('user_id', $userId)
            ->whereDate('created_at', today())
            ->where('status', 'completed')
            ->count();

        $recentTransactions = Transaction::with('customer')
            ->where('user_id', $userId)
            ->latest()
            ->take(5)
            ->get();

        return view('kasir.dashboard', compact(
            'todaySales',
            'todayTransactions',
            'recentTransactions'
        ));
    }
}