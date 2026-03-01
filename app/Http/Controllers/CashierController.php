<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CashierController extends Controller
{

    public function index()
    {
        $categories = Category::all();
        $products = Product::where('stock', '>', 0)->get(); // ← tambahkan ini
        $cart = session()->get('cart', []);
        $layout = auth()->user()->isKasir() ? 'cashier.layouts.main' : 'admin.layouts.main';

        return view('cashier.index', compact('categories', 'products', 'cart', 'layout'));
    }
    // ==============================
    // SEARCH PRODUCT (UPDATED)
    // ==============================
    public function searchProduct(Request $request)
    {
        $search = $request->get('q');
        $categoryId = $request->get('category');

        $query = Product::active();

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($categoryId && $categoryId !== 'all') {
            $query->where('category_id', $categoryId);
        }

        $products = $query->select(
                'id',
                'name',
                'sku',
                'selling_price',
                'stock',
                'unit',
                'image'
            )
            ->where('stock', '>', 0)
            ->limit(20)
            ->get()
            ->map(function ($product) {
                $product->image_url = $product->image
                    ? asset('storage/' . $product->image)
                    : asset('images/no-image.png');

                return $product;
            });

        return response()->json($products);
    }

    // ==============================
    // CART
    // ==============================
    public function addToCart(Request $request)
    {
        $product = Product::findOrFail($request->product_id);
        
        if ($product->stock <= 0) {
            return response()->json(['error' => 'Stok produk habis.'], 400);
        }

        $cart = session()->get('cart', []);
        
        if (isset($cart[$product->id])) {
            $cart[$product->id]['quantity']++;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'price' => $product->selling_price,
                'quantity' => 1,
                'unit' => $product->unit
            ];
        }
        
        session()->put('cart', $cart);

        return response()->json([
            'success' => 'Produk ditambahkan ke keranjang.',
            'cart' => $cart
        ]);
    }

    public function updateCartQuantity(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$request->id])) {

            $product = Product::find($request->id);

            if ($request->quantity > $product->stock) {
                return response()->json(['error' => 'Stok tidak mencukupi.'], 400);
            }
            
            $cart[$request->id]['quantity'] = $request->quantity;
            session()->put('cart', $cart);
        }
        
        return response()->json([
            'success' => 'Jumlah produk diperbarui.',
            'cart' => $cart
        ]);
    }

    public function removeFromCart(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if (isset($cart[$request->id])) {
            unset($cart[$request->id]);
            session()->put('cart', $cart);
        }
        
        return response()->json([
            'success' => 'Produk dihapus dari keranjang.',
            'cart' => $cart
        ]);
    }

    // ==============================
    // PROCESS PAYMENT
    // ==============================
    public function processPayment(Request $request)
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return response()->json(['error' => 'Keranjang masih kosong.'], 400);
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,debit,credit,ewallet',
            'amount_paid' => 'required|numeric|min:0',
            'discount_amount' => 'nullable|numeric|min:0',
        ]);

        $subtotal = 0;

        foreach($cart as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        $discount = $validated['discount_amount'] ?? 0;
        $total = $subtotal - $discount;
        
        if ($validated['amount_paid'] < $total) {
            return response()->json(['error' => 'Jumlah bayar kurang.'], 400);
        }

        try {
            DB::beginTransaction();

            $transaction = Transaction::create([
                'invoice_number' => Transaction::generateInvoiceNumber(),
                'transaction_date' => now(),
                'user_id' => Auth::id() ?? 1,
                'subtotal' => $subtotal,
                'discount_amount' => $discount,
                'total_amount' => $total,
                'payment_method' => $validated['payment_method'],
                'amount_paid' => $validated['amount_paid'],
                'change_amount' => $validated['amount_paid'] - $total,
            ]);

            foreach($cart as $item) {

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $item['id'],
                    'product_name' => $item['name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'discount_amount' => 0,
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);

                // Update Stock
                $product = Product::find($item['id']);
                $product->decrement('stock', $item['quantity']);

                // Record Stock Movement
                StockMovement::create([
                    'product_id' => $item['id'],
                    'transaction_id' => $transaction->id,
                    'type' => 'out',
                    'quantity' => -$item['quantity'],
                    'notes' => 'Penjualan POS',
                    'created_by' => Auth::id() ?? 1,
                ]);
            }

            DB::commit();
            session()->forget('cart');

            return response()->json([
                'success' => 'Transaksi berhasil diproses.',
                'transaction_id' => $transaction->id
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'error' => 'Gagal memproses transaksi: ' . $e->getMessage()
            ], 500);
        }
    }
}