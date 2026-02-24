<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Mostrar todos los favoritos del usuario autenticado
     */
    public function index()
    {
        $favoriteIds = Favorite::where('user_id', Auth::id())
            ->pluck('product_id')
            ->toArray();

        $products = Product::whereIn('id', $favoriteIds)
            ->orderBy('name')
            ->get();

        return view('favorites.index', compact('products', 'favoriteIds'));
    }

    /**
     * Agregar o quitar un producto de favoritos (soporta AJAX y form POST)
     */
    public function toggle(Request $request, Product $product)
    {
        $userId    = Auth::id();
        $favorite  = Favorite::where('user_id', $userId)
                        ->where('product_id', $product->id)
                        ->first();

        if ($favorite) {
            $favorite->delete();
            $isFavorite = false;
            $message    = "«{$product->name}» eliminado de favoritos.";
        } else {
            Favorite::create([
                'user_id'    => $userId,
                'product_id' => $product->id,
            ]);
            $isFavorite = true;
            $message    = "«{$product->name}» agregado a favoritos.";
        }

        // Respuesta AJAX
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'is_favorite' => $isFavorite,
                'message'     => $message,
            ]);
        }

        // Respuesta normal (redirect)
        return back()->with('fav_success', $message);
    }
}
