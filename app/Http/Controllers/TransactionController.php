<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    public function index()
    {
        $transactions = Transaction::with(['product', 'user'])
            ->latest()
            ->get();

        return response()->json($transactions);
    }

    public function store(Request $request)
    {
        if (!$request->user()->can('create', 'transactions')) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out,adjustment',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string',
        ]);

        DB::beginTransaction();

        try {
            $product = Product::findOrFail($validated['product_id']);

            // Update product quantity based on transaction type
            switch ($validated['type']) {
                case 'in':
                    $product->quantity += $validated['quantity'];
                    break;
                case 'out':
                    if ($product->quantity < $validated['quantity']) {
                        return response()->json([
                            'message' => 'Insufficient stock'
                        ], 422);
                    }
                    $product->quantity -= $validated['quantity'];
                    break;
                case 'adjustment':
                    $product->quantity = $validated['quantity'];
                    break;
            }

            $product->save();

            $transaction = Transaction::create([
                'product_id' => $validated['product_id'],
                'user_id' => $request->user()->id,
                'type' => $validated['type'],
                'quantity' => $validated['quantity'],
                'reason' => $validated['reason'],
            ]);

            DB::commit();

            return response()->json($transaction->load(['product', 'user']), 201);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['message' => 'Transaction failed'], 500);
        }
    }

    public function show(Transaction $transaction)
    {
        return response()->json($transaction->load(['product', 'user']));
    }

    public function recent()
    {
        $transactions = Transaction::with(['product', 'user'])
            ->where('created_at', '>=', now()->subHours(24))
            ->latest()
            ->get();

        return response()->json($transactions);
    }
}
