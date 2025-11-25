<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TransactionController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $transactions = Transaction::with('user')->latest()->get();
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $query = Product::where('stock', '>', 0);
        
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                //   ->orWhere('barcode', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }
        
        $products = $query->get();
        $invoice = 'INV-' . date('YmdHis') . '-' . Str::random(5);
        
        return view('transactions.create', compact('products', 'invoice'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_number' => 'required|string|unique:transactions',
            'total' => 'required|numeric|min:0',
            'cash' => 'required|numeric|min:0',
            'products' => 'required|array',
            'products.*.id' => 'required|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'note' => 'nullable|string',
        ]);

        if ($request->cash < $request->total) {
            return redirect()->back()->with('error', 'Paid amount must be greater than or equal to total price')->withInput();
        }

        $changeAmount = $request->cash - $request->total;

        DB::beginTransaction();

        try {
            // Create transaction
            $transaction = Transaction::create([
                'user_id' => auth()->id(),
                'invoice_number' => $request->invoice_number,
                'total' => $request->total,
                'cash' => $request->cash,
                'change' => $changeAmount,
                'note' => $request->note,
            ]);

            // Create transaction details and update product stock
            foreach ($request->products as $product) {
                $productModel = Product::findOrFail($product['id']);
                
                // Check if stock is sufficient
                if ($productModel->stock < $product['quantity']) {
                    throw new \Exception("Insufficient stock for product: {$productModel->name}");
                }

                // Create transaction detail
                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'product_id' => $product['id'],
                    'quantity' => $product['quantity'],
                    'price' => $productModel->price,
                    'subtotal' => $productModel->price * $product['quantity'],
                ]);

                // Update product stock
                $productModel->update([
                    'stock' => $productModel->stock - $product['quantity']
                ]);
            }

            DB::commit();

            return redirect()->route('transactions.show', $transaction)
                ->with('success', 'Transaction completed successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage())->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['details.product', 'user']);
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Print receipt for the transaction.
     */
    public function print(Transaction $transaction)
    {
        $transaction->load(['details.product', 'user']);
        return view('transactions.print', compact('transaction'));
    }

    /**
     * Add product to transaction cart using session.
     */
    public function addProduct(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:0', // Ubah dari min:1 ke min:0 untuk mengizinkan penghapusan
        ]);

        $product = Product::findOrFail($request->product_id);
        
        // Initialize cart session if it doesn't exist
        if (!session()->has('cart')) {
            session(['cart' => []]);
        }

        $cart = session('cart');
        
        // Jika quantity adalah 0, hapus produk dari keranjang
        if ($request->quantity == 0) {
            foreach ($cart as $key => $item) {
                if ($item['id'] == $product->id) {
                    unset($cart[$key]);
                    session(['cart' => array_values($cart)]); // Reset array keys
                    return redirect()->back()->with('success', "Product {$product->name} removed from cart");
                }
            }
            return redirect()->back();
        }
        
        // Check if stock is sufficient
        if ($product->stock < $request->quantity) {
            return redirect()->back()->with('error', "Insufficient stock for product: {$product->name}");
        }
        
        // Check if product already exists in cart
        $existingProduct = null;
        foreach ($cart as $key => $item) {
            if ($item['id'] == $product->id) {
                $existingProduct = $key;
                break;
            }
        }

        if ($existingProduct !== null) {
            // Update quantity if product already exists
            $cart[$existingProduct]['quantity'] = $request->quantity; // Langsung gunakan quantity dari request
            $cart[$existingProduct]['subtotal'] = $product->price * $request->quantity;
        } else {
            // Add new product to cart
            $cart[] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->quantity,
                'subtotal' => $product->price * $request->quantity,
                'stock' => $product->stock
            ];
        }

        session(['cart' => $cart]);
        
        return redirect()->back()->with('success', "Product {$product->name} added to cart");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        DB::beginTransaction();
        
        try {
            // Get all transaction details to restore product stock
            $details = $transaction->details;
            
            // Restore stock for each product
            foreach ($details as $detail) {
                $product = $detail->product;
                $product->stock += $detail->quantity;
                $product->save();
            }
            
            // Delete the transaction (this will also delete related details due to cascade)
            $transaction->delete();
            
            DB::commit();
            
            return redirect()->route('transactions.index')
                ->with('success', 'Transaction has been deleted successfully');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Failed to delete transaction: ' . $e->getMessage());
        }
    }
}