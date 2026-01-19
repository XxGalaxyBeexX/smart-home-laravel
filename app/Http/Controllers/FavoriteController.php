<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    public function toggle(Request $request, Product $product)
    {
        $user = $request->user(); // т.к. роут будет под auth

        $exists = $user->favorites()->where('product_id', $product->id)->exists();

        if ($exists) {
            $user->favorites()->detach($product->id);
            $isFavorite = false;
        } else {
            $user->favorites()->attach($product->id);
            $isFavorite = true;
        }

        // если запрос через fetch() — вернем JSON
        if ($request->wantsJson()) {
            return response()->json(['ok' => true, 'is_favorite' => $isFavorite]);
        }

        // если обычная форма — просто назад
        return back();
    }
}
