<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Mostrar el carrito de compras
     */
    public function index()
    {
        $cartItems = session('cart', []);
        $products  = collect();
        $total     = 0;

        if (!empty($cartItems)) {
            $dbProducts = Product::whereIn('id', array_keys($cartItems))->get()->keyBy('id');

            foreach ($cartItems as $productId => $quantity) {
                if ($dbProducts->has($productId)) {
                    $product  = $dbProducts[$productId];
                    $subtotal = $product->price * $quantity;
                    $total   += $subtotal;

                    $products->push((object)[
                        'product'  => $product,
                        'quantity' => $quantity,
                        'subtotal' => $subtotal,
                    ]);
                }
            }
        }

        return view('cart.index', compact('products', 'total'));
    }

    /**
     * Agregar un producto al carrito
     */
    public function add(Request $request, Product $product)
    {
        // Protección server-side: requiere autenticación
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['redirect' => route('login')], 401);
            }
            return redirect()->route('login')
                ->with('info', 'Inicia sesión para agregar productos al carrito.');
        }

        $request->validate([
            'quantity' => 'integer|min:1|max:99',
        ]);

        $quantity = (int) $request->input('quantity', 1);
        $cart     = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id] = min($cart[$product->id] + $quantity, 99);
        } else {
            $cart[$product->id] = $quantity;
        }

        session(['cart' => $cart]);

        return back()->with('cart_success', "«{$product->name}» agregado al carrito.");
    }

    /**
     * Actualizar la cantidad de un producto en el carrito
     */
    public function update(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1|max:99',
        ]);

        $cart     = session('cart', []);
        $quantity = (int) $request->input('quantity');

        if (isset($cart[$productId])) {
            $cart[$productId] = $quantity;
            session(['cart' => $cart]);
        }

        return back()->with('cart_success', 'Cantidad actualizada.');
    }

    /**
     * Eliminar un producto del carrito
     */
    public function remove($productId)
    {
        $cart = session('cart', []);

        if (isset($cart[$productId])) {
            $name = Product::find($productId)?->name ?? 'Producto';
            unset($cart[$productId]);
            session(['cart' => $cart]);
            return back()->with('cart_success', "«{$name}» eliminado del carrito.");
        }

        return back();
    }

    /**
     * Vaciar todo el carrito
     */
    public function clear()
    {
        session()->forget('cart');
        return back()->with('cart_success', 'El carrito ha sido vaciado.');
    }
}
