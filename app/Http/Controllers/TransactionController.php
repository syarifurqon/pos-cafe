<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'items'          => 'required|array|min:1',
            'items.*.id'     => 'required|exists:products,id',
            'items.*.qty'    => 'required|integer|min:1',
            'amount_tendered'=> 'required|numeric|min:0',
            'payment_method' => 'required|string|in:cash,qris,transfer',
        ]);

        $items = $request->input('items');
        $total = 0;

        // Validate stock and calculate total
        foreach ($items as $item) {
            $product = Product::findOrFail($item['id']);
            if ($product->stock < $item['qty']) {
                return response()->json([
                    'success' => false,
                    'message' => "Stok {$product->name} tidak cukup (tersisa {$product->stock}).",
                ], 422);
            }
            $total += $product->price * $item['qty'];
        }

        if ($request->amount_tendered < $total) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah pembayaran kurang dari total belanja.',
            ], 422);
        }

        DB::beginTransaction();
        try {
            $transaction = Transaction::create([
                'user_id'        => Auth::id(),
                'total_amount'   => $total,
                'payment_method' => $request->payment_method,
                'amount_tendered'=> $request->amount_tendered,
                'change_amount'  => $request->amount_tendered - $total,
                'status'         => 'completed',
            ]);

            foreach ($items as $item) {
                $product = Product::find($item['id']);
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id'     => $product->id,
                    'quantity'       => $item['qty'],
                    'price'          => $product->price,
                    'subtotal'       => $product->price * $item['qty'],
                ]);
                $product->decrement('stock', $item['qty']);
            }

            DB::commit();

            $transaction->load('details.product', 'user');

            return response()->json([
                'success'     => true,
                'message'     => 'Transaksi berhasil!',
                'transaction' => $transaction,
                'change'      => $transaction->change_amount,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function index()
    {
        $transactions = Transaction::with('user', 'details.product')
            ->latest()
            ->paginate(15);
        return view('transactions.index', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('user', 'details.product');
        return view('transactions.show', compact('transaction'));
    }

    public function receipt(Transaction $transaction)
    {
        $transaction->load('user', 'details.product');
        return view('transactions.receipt', compact('transaction'));
    }
}
