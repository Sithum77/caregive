<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CartController extends Controller
{
    /**
     * Display the shopping cart and checkout form.
     */
    public function index(): View
    {
        $cart = session('cart', []);
        $productIds = array_keys($cart);
        $products = Product::whereIn('id', $productIds)->get()->keyBy('id');

        $items = [];
        $total = 0;

        foreach ($cart as $productId => $entry) {
            $product = $products->get($productId);
            if (! $product) {
                continue;
            }
            $quantity = max(1, (int) ($entry['quantity'] ?? 1));
            $subtotal = $product->price * $quantity;
            $total += $subtotal;

            $items[] = [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => $subtotal,
            ];
        }

        return view('cart', compact('items', 'total'));
    }

    /**
     * Add a product to the session cart.
     */
    public function add(Request $request, Product $product): RedirectResponse
    {
        if ($product->stock < 1) {
            return back()->with('error', $product->name.' is currently out of stock.');
        }

        $cart = session('cart', []);
        $currentQty = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQty = $currentQty + 1;

        if ($newQty > $product->stock) {
            return back()->with('error', 'Only '.$product->stock.' unit(s) of '.$product->name.' available in stock.');
        }

        $cart[$product->id] = [
            'quantity' => $newQty,
        ];
        session(['cart' => $cart]);

        return back()->with('success', $product->name.' added to your cart.');
    }

    /**
     * Update the quantity of an item in the session cart.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $cart = session('cart', []);

        if (! isset($cart[$product->id])) {
            return redirect()->route('cart.index');
        }

        $action = $request->input('action');
        $quantity = (int) $cart[$product->id]['quantity'];

        if ($action === 'increase') {
            $quantity++;
        } elseif ($action === 'decrease') {
            $quantity--;
        } else {
            $quantity = (int) $request->input('quantity', $quantity);
        }

        if ($quantity <= 0) {
            unset($cart[$product->id]);
            session(['cart' => $cart]);

            return back()->with('success', $product->name.' removed from cart.');
        }

        if ($quantity > $product->stock) {
            return back()->with('error', 'Only '.$product->stock.' unit(s) of '.$product->name.' available.');
        }

        $cart[$product->id]['quantity'] = $quantity;
        session(['cart' => $cart]);

        return back()->with('success', 'Cart updated.');
    }

    /**
     * Remove a product from the session cart.
     */
    public function remove(Product $product): RedirectResponse
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', $product->name.' removed from your cart.');
    }

    /**
     * Process checkout and persist Order and OrderItem records.
     */
    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'delivery_address' => ['required', 'string', 'max:500'],
            'phone' => ['required', 'string', 'max:30'],
            'payment_method' => ['required', 'in:Cash on Delivery,Card'],
        ]);

        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        try {
            DB::transaction(function () use ($cart, $validated) {
                $totalAmount = 0;
                $lineItems = [];

                foreach ($cart as $productId => $entry) {
                    $product = Product::lockForUpdate()->find($productId);
                    $quantity = max(1, (int) ($entry['quantity'] ?? 1));

                    if (! $product || $product->stock < $quantity) {
                        $name = $product ? $product->name : 'Selected item';
                        throw new RuntimeException("Insufficient stock for {$name}.");
                    }

                    $totalAmount += $product->price * $quantity;
                    $lineItems[] = [
                        'product' => $product,
                        'quantity' => $quantity,
                    ];
                }

                $order = Order::create([
                    'user_id' => Auth::id(),
                    'delivery_address' => $validated['delivery_address'],
                    'phone' => $validated['phone'],
                    'payment_method' => $validated['payment_method'],
                    'total_amount' => $totalAmount,
                    'status' => 'Pending',
                ]);

                foreach ($lineItems as $item) {
                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $item['product']->id,
                        'product_name' => $item['product']->name,
                        'quantity' => $item['quantity'],
                        'price' => $item['product']->price,
                    ]);

                    $item['product']->decrement('stock', $item['quantity']);
                }
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        session()->forget('cart');

        return redirect()
            ->route('dashboard')
            ->with('success', 'Order placed successfully! You can track its status below.');
    }
}
