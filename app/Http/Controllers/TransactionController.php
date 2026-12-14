<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\Refund;
use App\Models\PaymentMethod;
use App\Models\Promotion;
use App\Models\Customer;
use App\Models\CustomerPointHistory;
use App\Models\PosSetting;
use App\Support\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Barryvdh\DomPDF\Facade\Pdf;

class TransactionController extends Controller
{
    public function index()
    {
        $products = Product::with([
            'category',
            'variants' => function ($query) {
                $query->where('is_active', true)
                    ->orderBy('sort_order')
                    ->with([
                        'options' => function ($query) {
                            $query->where('is_active', true)
                                ->orderBy('sort_order');
                        }
                    ]);
            }
        ])
            ->where('is_active', true)
            ->get();

        $categories = Category::whereHas('products', function ($query) {
            $query->where('is_active', true);
        })->get();

        $paymentMethods = PaymentMethod::where('is_active', true)
            ->orderBy('name')
            ->get();

        $promotions = Promotion::where('is_active', true)
            ->orderBy('name')
            ->get();

        $customers = Customer::orderBy('name')->get();

        $posSettings = PosSetting::firstOrCreate(
        ['id' => 1],
        [
            'tax_enabled' => false,
            'tax_type' => 'percentage',
            'tax_value' => 0,
            'service_fee_enabled' => false,
            'service_fee_type' => 'percentage',
            'service_fee_value' => 0,
        ]
    );

        return view('transactions.index', compact(
            'products',
            'categories',
            'paymentMethods',
            'promotions',
            'customers',
            'posSettings'
        ));
    }

    public function history()
    {
        $transactions = Transaction::with('user')
            ->latest()
            ->paginate(10);

        return view('transactions.history', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items.product');

        return view('transactions.show', compact('transaction'));
    }

    public function downloadPdf(Transaction $transaction)
    {
        $transaction->load('items.product');

        $settings = PosSetting::firstOrCreate(
            ['id' => 1],
            [
                'tax_enabled' => false,
                'tax_type' => 'percentage',
                'tax_value' => 0,
                'service_fee_enabled' => false,
                'service_fee_type' => 'percentage',
                'service_fee_value' => 0,
            ]
        );

        $logoPath = null;

        if (
            $settings->store_logo &&
            Storage::disk('public')->exists($settings->store_logo)
        ) {
            $logoPath = Storage::disk('public')->path($settings->store_logo);
        }

        $pdf = Pdf::loadView('transactions.pdf', [
            'transaction' => $transaction,
            'settings' => $settings,
            'logoPath' => $logoPath,
        ]);

        return $pdf->download(
            'Struk-' . $transaction->invoice_number . '.pdf'
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1'],

            'items.*.product_id' => [
                'required',
                'integer',
                'exists:products,id',
            ],

            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
            ],

            'items.*.note' => [
                'nullable',
                'string',
                'max:500',
            ],

            'items.*.variants' => [
                'nullable',
                'array',
            ],

            'paid_amount' => [
                'required',
                'numeric',
                'min:0',
            ],

            'payment_method' => [
                'required',
                'integer',
                'exists:payment_methods,id,is_active,1',
            ],

            'order_type' => [
                'required',
                'in:dine_in,take_away',
            ],

            'customer_id' => [
                'nullable',
                'integer',
                'exists:customers,id',
            ],

            'redeem_points' => [
                'nullable',
                'integer',
                'min:0',
                'multiple_of:100',
            ],

            'promotion_id' => [
                'nullable',
                'integer',
                'exists:promotions,id,is_active,1',
            ],
        ]);

        try {
            $transaction = DB::transaction(function () use ($validated) {

            $posSettings = PosSetting::firstOrCreate(
                    ['id' => 1],
                    [
                        'tax_enabled' => false,
                        'tax_type' => 'percentage',
                        'tax_value' => 0,
                        'service_fee_enabled' => false,
                        'service_fee_type' => 'percentage',
                        'service_fee_value' => 0,
                    ]
                );

                $posSettings = PosSetting::whereKey($posSettings->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $paymentMethod = PaymentMethod::where(
                    'id',
                    $validated['payment_method']
                )
                    ->where('is_active', true)
                    ->firstOrFail();

                /*
                 * Validasi varian dan hitung subtotal di server.
                 * Harga tambahan dari browser tidak digunakan.
                 */
                $preparedItems = [];
                $subtotalAmount = 0;

                foreach ($validated['items'] as $item) {

                    $product = Product::where('is_active', true)
                        ->with([
                            'variants' => function ($query) {
                                $query->where('is_active', true)
                                    ->with([
                                        'options' => function ($query) {
                                            $query->where('is_active', true);
                                        }
                                    ]);
                            }
                        ])
                        ->findOrFail($item['product_id']);

                    $submittedVariants = $item['variants'] ?? [];

                    if (!is_array($submittedVariants)) {
                        throw new \Exception(
                            "Pilihan varian untuk {$product->name} tidak valid."
                        );
                    }

                    $activeVariants = $product->variants->keyBy('id');
                    $selectedOptions = [];
                    $additionalPrice = 0;

                    // Tolak varian yang bukan milik produk ini atau sudah tidak aktif.
                    foreach ($submittedVariants as $variantId => $optionId) {

                        if (!$activeVariants->has((int) $variantId)) {
                            throw new \Exception(
                                "Varian untuk {$product->name} tidak valid."
                            );
                        }

                        $variant = $activeVariants->get((int) $variantId);

                        $option = $variant->options->firstWhere(
                            'id',
                            (int) $optionId
                        );

                        if (!$option) {
                            throw new \Exception(
                                "Pilihan {$variant->name} untuk {$product->name} tidak valid atau sudah tidak aktif."
                            );
                        }

                        $selectedOptions[] = [
                            'variant_name' => $variant->name,
                            'option_name' => $option->name,
                            'additional_price' => (float) $option->additional_price,
                        ];

                        $additionalPrice += (float) $option->additional_price;
                    }

                    // Pastikan setiap varian wajib sudah dipilih.
                    foreach ($activeVariants as $variant) {

                        $hasSelection = array_key_exists(
                            (string) $variant->id,
                            $submittedVariants
                        ) || array_key_exists(
                            $variant->id,
                            $submittedVariants
                        );

                        if ($variant->is_required && !$hasSelection) {
                            throw new \Exception(
                                "Pilih {$variant->name} untuk produk {$product->name} terlebih dahulu."
                            );
                        }
                    }

                    $unitPrice = (float) $product->sell_price + $additionalPrice;

                    $itemSubtotal = $unitPrice * (int) $item['quantity'];

                    $preparedItems[] = [
                        'product' => $product,
                        'quantity' => (int) $item['quantity'],
                        'note' => $item['note'] ?? null,
                        'unit_price' => $unitPrice,
                        'cost_price' => (float) $product->purchase_price,
                        'subtotal' => $itemSubtotal,
                        'variants' => $selectedOptions,
                    ];

                    $subtotalAmount += $itemSubtotal;
                }

                /*
                 * Hitung diskon berdasarkan promo aktif dari database.
                 * Nilai diskon yang dikirim browser tidak digunakan.
                 */
                $promotion = null;
                $promotionName = null;
                $discountAmount = 0;

                if (!empty($validated['promotion_id'])) {

                    $promotion = Promotion::where('is_active', true)
                        ->findOrFail($validated['promotion_id']);

                    $promotionName = $promotion->name;

                    if ($promotion->discount_type === 'percentage') {

                        $discountAmount = $subtotalAmount
                            * ((float) $promotion->discount_value / 100);

                    } else {

                        $discountAmount = min(
                            (float) $promotion->discount_value,
                            $subtotalAmount
                        );
                    }

                    $discountAmount = round(
                        min($discountAmount, $subtotalAmount),
                        2
                    );
                }

                // Ambil data pelanggan dan kunci selama transaksi.
                $customer = null;

                if (!empty($validated['customer_id'])) {

                    $customer = Customer::whereKey($validated['customer_id'])
                        ->lockForUpdate()
                        ->firstOrFail();
                }

                /*
                 * Hitung diskon Member 5%.
                 * Diskon Member diterapkan setelah diskon promosi.
                 */
                $memberDiscountAmount = 0;

                if ($customer && $customer->is_member) {

                    $remainingAmount = max(
                        0,
                        $subtotalAmount - $discountAmount
                    );

                    $memberDiscountAmount = round(
                        $remainingAmount * 0.05,
                        2
                    );
                }

                /*
                 * Hitung nilai penukaran poin.
                 * Setiap 100 poin bernilai Rp5.000.
                 */
                $redeemPoints = (int) ($validated['redeem_points'] ?? 0);

                $pointsRewardAmount = 0;

                if ($redeemPoints > 0) {

                    // Penukaran hanya berlaku untuk pelanggan Member.
                    if (!$customer || !$customer->is_member) {
                        throw new \Exception(
                            'Penukaran poin hanya berlaku untuk pelanggan Member.'
                        );
                    }

                    // Pastikan saldo poin mencukupi.
                    if ($redeemPoints > (int) $customer->points_balance) {
                        throw new \Exception(
                            'Saldo poin pelanggan tidak mencukupi.'
                        );
                    }

                    $pointsRewardAmount = ($redeemPoints / 100) * 5000;
                }

                    /*
                    * Hitung total setelah diskon promosi dan Member.
                    */
                    $amountBeforeReward = max(
                        0,
                        round(
                            $subtotalAmount
                            - $discountAmount
                            - $memberDiscountAmount,
                            2
                        )
                    );

                    // Reward poin tidak boleh melebihi tagihan.
                    if ($pointsRewardAmount > $amountBeforeReward) {
                        throw new \Exception(
                            'Nilai penukaran poin melebihi total belanja.'
                        );
                    }

                    /*
                    * Total setelah penukaran poin.
                    */
                    $baseAmount = max(
                        0,
                        round($amountBeforeReward - $pointsRewardAmount, 2)
                    );

                    /*
                    * Hitung biaya layanan.
                    */
                    $serviceFeeAmount = 0;

                    if ($posSettings->service_fee_enabled && $baseAmount > 0) {
                        if ($posSettings->service_fee_type === 'percentage') {
                            $serviceFeeAmount = $baseAmount
                                * ((float) $posSettings->service_fee_value / 100);
                        } else {
                            $serviceFeeAmount = (float) $posSettings->service_fee_value;
                        }
                    }

                    $serviceFeeAmount = round(max(0, $serviceFeeAmount), 2);

                    /*
                    * Pajak dihitung dari total setelah biaya layanan.
                    */
                    $taxBase = $baseAmount + $serviceFeeAmount;

                    $taxAmount = 0;

                    if ($posSettings->tax_enabled && $taxBase > 0) {
                        if ($posSettings->tax_type === 'percentage') {
                            $taxAmount = $taxBase
                                * ((float) $posSettings->tax_value / 100);
                        } else {
                            $taxAmount = (float) $posSettings->tax_value;
                        }
                    }

                    $taxAmount = round(max(0, $taxAmount), 2);

                    /*
                    * Total akhir transaksi.
                    */
                    $totalAmount = round(
                        $baseAmount + $serviceFeeAmount + $taxAmount,
                        2
                    );

                /*
                 * Hitung pembayaran.
                 * Pembayaran non-tunai otomatis lunas.
                 */
                $paidAmount = $paymentMethod->code === 'cash'
                    ? (float) $validated['paid_amount']
                    : $totalAmount;

                if (
                    $paymentMethod->code === 'cash'
                    && $paidAmount < $totalAmount
                ) {
                    throw new \Exception(
                        'Uang pembayaran kurang dari total transaksi.'
                    );
                }

                /*
                 * Simpan transaksi.
                 */
                $transaction = Transaction::create([
                    'invoice_number' => 'INV-' . now()->format('YmdHis') . '-' . rand(100, 999),
                    'user_id' => auth()->id(),
                    'customer_id' => $validated['customer_id'] ?? null,
                    'subtotal_amount' => $subtotalAmount,
                    'discount_amount' => $discountAmount,
                    'member_discount_amount' => $memberDiscountAmount,
                    'points_redeemed' => $redeemPoints,
                    'points_reward_amount' => $pointsRewardAmount,
                    'service_fee_enabled' => $posSettings->service_fee_enabled,
                    'service_fee_type' => $posSettings->service_fee_type,
                    'service_fee_value' => $posSettings->service_fee_value,
                    'service_fee_amount' => $serviceFeeAmount,

                    'tax_enabled' => $posSettings->tax_enabled,
                    'tax_type' => $posSettings->tax_type,
                    'tax_value' => $posSettings->tax_value,
                    'tax_amount' => $taxAmount,
                    'promotion_name' => $promotionName,
                    'total_amount' => $totalAmount,
                    'paid_amount' => $paidAmount,
                    'change_amount' => max(0, $paidAmount - $totalAmount),
                    'payment_method' => $paymentMethod->name,
                    'order_type' => $validated['order_type'],
                    'status' => 'completed',
                ]);

                /*
                 * Simpan item transaksi dan kurangi stok produk.
                 */
                foreach ($preparedItems as $preparedItem) {

                    $product = Product::where('is_active', true)
                        ->lockForUpdate()
                        ->findOrFail($preparedItem['product']->id);

                    $quantity = $preparedItem['quantity'];

                    if ($product->stock < $quantity) {
                        throw new \Exception(
                            "Stok {$product->name} tidak mencukupi. Stok tersedia hanya {$product->stock}."
                        );
                    }

                    $transactionItem = $transaction->items()->create([
                        'product_id' => $product->id,
                        'price' => $preparedItem['unit_price'],
                        'cost_price' => $preparedItem['cost_price'],
                        'quantity' => $quantity,
                        'subtotal' => $preparedItem['subtotal'],
                        'note' => $preparedItem['note'],
                    ]);

                    foreach ($preparedItem['variants'] as $selectedVariant) {

                        $transactionItem->variants()->create([
                            'variant_name' => $selectedVariant['variant_name'],
                            'option_name' => $selectedVariant['option_name'],
                            'additional_price' => $selectedVariant['additional_price'],
                        ]);
                    }

                    $product->stockMovements()->create([
                        'type' => 'out',
                        'quantity' => $quantity,
                        'reference_type' => Transaction::class,
                        'reference_id' => $transaction->id,
                    ]);

                    $product->decrement('stock', $quantity);
                }

                /*
                 * Catat penukaran poin dan kurangi saldo pelanggan.
                 */
                if ($redeemPoints > 0) {

                    CustomerPointHistory::create([
                        'customer_id' => $customer->id,
                        'transaction_id' => $transaction->id,
                        'reference_key' => 'transaction_' . $transaction->id . '_redeem',
                        'type' => 'redeem',
                        'points' => -$redeemPoints,
                        'description' => 'Penukaran poin untuk transaksi ' . $transaction->invoice_number,
                    ]);

                    $customer->decrement(
                        'points_balance',
                        $redeemPoints
                    );
                }

                /*
                 * Berikan poin kepada pelanggan Member.
                 * Setiap Rp10.000 menghasilkan 1 poin.
                 * Perhitungan berdasarkan total akhir setelah seluruh diskon.
                 */
                $pointsEarned = 0;

                if ($customer && $customer->is_member) {
                    $pointsEarned = (int) floor($baseAmount / 10000);
                }

                // Simpan jumlah poin pada transaksi.
                $transaction->update([
                    'points_earned' => $pointsEarned,
                ]);

                /*
                 * Catat riwayat dan tambahkan saldo poin pelanggan.
                 */
                if ($pointsEarned > 0) {

                    CustomerPointHistory::create([
                        'customer_id' => $customer->id,
                        'transaction_id' => $transaction->id,
                        'reference_key' => 'transaction_' . $transaction->id . '_earn',
                        'type' => 'earn',
                        'points' => $pointsEarned,
                        'description' => 'Poin dari transaksi ' . $transaction->invoice_number,
                    ]);

                    $customer->increment(
                        'points_balance',
                        $pointsEarned
                    );
                }

                                ActivityLogger::record(
                    'created',
                    'transactions',
                    'Membuat transaksi: ' . $transaction->invoice_number,
                    $transaction,
                    [
                        'invoice_number' => $transaction->invoice_number,
                        'total_amount' => $transaction->total_amount,
                        'payment_method' => $transaction->payment_method,
                        'order_type' => $transaction->order_type,
                        'items_count' => count($preparedItems),
                    ]
                );

                return $transaction;
            });

            return redirect()
                ->route('transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil disimpan.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function refund(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        try {

            DB::transaction(function () use ($transaction, $validated) {

                $transaction = Transaction::whereKey($transaction->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($transaction->status !== 'completed') {
                    throw new \Exception(
                        'Hanya transaksi selesai yang dapat direfund.'
                    );
                }

                if ($transaction->refunds()->exists()) {
                    throw new \Exception(
                        'Transaksi ini sudah pernah direfund.'
                    );
                }

                $transaction->load('items');

                $refund = Refund::create([
                    'transaction_id' => $transaction->id,
                    'user_id' => auth()->id(),
                    'amount' => $transaction->total_amount,
                    'reason' => $validated['reason'],
                ]);

                foreach ($transaction->items as $item) {

                    $product = Product::lockForUpdate()
                        ->find($item->product_id);

                    if (!$product) {
                        throw new \Exception(
                            'Produk transaksi tidak ditemukan. Refund dibatalkan.'
                        );
                    }

                    $product->increment('stock', $item->quantity);

                    $product->stockMovements()->create([
                        'type' => 'in',
                        'quantity' => $item->quantity,
                        'reference_type' => Refund::class,
                        'reference_id' => $refund->id,
                    ]);
                }

                // Batalkan poin yang diperoleh dari transaksi.
                $this->reverseEarnedPoints(
                    $transaction,
                    'Refund transaksi'
                );

                // Kembalikan poin yang digunakan untuk transaksi.
                $this->restoreRedeemedPoints(
                    $transaction,
                    'Pengembalian poin karena refund'
                );

                $transaction->update([
                    'status' => 'refunded',
                ]);

                ActivityLogger::record(
                    'refunded',
                    'transactions',
                    'Memproses refund transaksi: ' . $transaction->invoice_number,
                    $transaction,
                    [
                        'invoice_number' => $transaction->invoice_number,
                        'amount' => $transaction->total_amount,
                        'reason' => $validated['reason'],
                    ]
                );
            });

            return redirect()
                ->route('transactions.show', $transaction)
                ->with('success', 'Refund berhasil diproses dan stok telah dikembalikan.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function void(Request $request, Transaction $transaction)
    {
        $validated = $request->validate([
            'reason' => ['required', 'string', 'max:1000'],
        ]);

        try {

            DB::transaction(function () use ($transaction, $validated) {

                $transaction = Transaction::whereKey($transaction->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($transaction->status !== 'completed') {
                    throw new \Exception(
                        'Hanya transaksi selesai yang dapat dibatalkan.'
                    );
                }

                if ($transaction->refunds()->exists()) {
                    throw new \Exception(
                        'Transaksi yang sudah direfund tidak dapat dibatalkan.'
                    );
                }

                $transaction->load('items');

                foreach ($transaction->items as $item) {

                    $product = Product::lockForUpdate()
                        ->find($item->product_id);

                    if (!$product) {
                        throw new \Exception(
                            'Produk transaksi tidak ditemukan. Pembatalan dibatalkan.'
                        );
                    }

                    $product->increment('stock', $item->quantity);

                    $product->stockMovements()->create([
                        'type' => 'in',
                        'quantity' => $item->quantity,
                        'reference_type' => Transaction::class,
                        'reference_id' => $transaction->id,
                    ]);
                }

                // Batalkan poin yang diperoleh dari transaksi.
                $this->reverseEarnedPoints(
                    $transaction,
                    'Pembatalan transaksi'
                );

                // Kembalikan poin yang digunakan untuk transaksi.
                $this->restoreRedeemedPoints(
                    $transaction,
                    'Pengembalian poin karena pembatalan transaksi'
                );

                $transaction->update([
                    'status' => 'voided',
                    'void_reason' => $validated['reason'],
                    'voided_by' => auth()->id(),
                    'voided_at' => now(),
                ]);

                ActivityLogger::record(
                    'voided',
                    'transactions',
                    'Membatalkan transaksi: ' . $transaction->invoice_number,
                    $transaction,
                    [
                        'invoice_number' => $transaction->invoice_number,
                        'amount' => $transaction->total_amount,
                        'reason' => $validated['reason'],
                    ]
                );
            });

            return redirect()
                ->route('transactions.show', $transaction)
                ->with('success', 'Transaksi berhasil dibatalkan dan stok telah dikembalikan.');

        } catch (\Exception $e) {

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    /*
     * Membatalkan poin yang diperoleh dari transaksi.
     */
    private function reverseEarnedPoints(
        Transaction $transaction,
        string $reason
    ): void {

        if (
            !$transaction->customer_id ||
            $transaction->points_earned <= 0
        ) {
            return;
        }

        $customer = Customer::whereKey($transaction->customer_id)
            ->lockForUpdate()
            ->firstOrFail();

        $referenceKey = 'transaction_'
            . $transaction->id
            . '_reverse_earn';

        // Cegah pembatalan poin tercatat dua kali.
        if (
            CustomerPointHistory::where('reference_key', $referenceKey)->exists()
        ) {
            return;
        }

        CustomerPointHistory::create([
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'reference_key' => $referenceKey,
            'type' => 'reverse_earn',
            'points' => -$transaction->points_earned,
            'description' => $reason . ' ' . $transaction->invoice_number,
        ]);

        $customer->decrement(
            'points_balance',
            $transaction->points_earned
        );
    }

    /*
     * Mengembalikan poin yang pernah ditukar pada transaksi.
     */
    private function restoreRedeemedPoints(
        Transaction $transaction,
        string $reason
    ): void {

        if (
            !$transaction->customer_id ||
            $transaction->points_redeemed <= 0
        ) {
            return;
        }

        $customer = Customer::whereKey($transaction->customer_id)
            ->lockForUpdate()
            ->firstOrFail();

        $referenceKey = 'transaction_'
            . $transaction->id
            . '_restore_redeem';

        // Cegah pengembalian poin tercatat dua kali.
        if (
            CustomerPointHistory::where('reference_key', $referenceKey)->exists()
        ) {
            return;
        }

        CustomerPointHistory::create([
            'customer_id' => $customer->id,
            'transaction_id' => $transaction->id,
            'reference_key' => $referenceKey,
            'type' => 'restore_redeem',
            'points' => $transaction->points_redeemed,
            'description' => $reason . ' ' . $transaction->invoice_number,
        ]);

        $customer->increment(
            'points_balance',
            $transaction->points_redeemed
        );
    }
}