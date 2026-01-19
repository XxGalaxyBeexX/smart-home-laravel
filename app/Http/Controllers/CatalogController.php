<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class CatalogController extends Controller
// {
//     //
// }
namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();

        $q = Product::with('category')->orderByDesc('id');

        // цена от/до
        if ($request->filled('price_from')) {
            $q->where('price', '>=', (int) $request->input('price_from'));
        }
        if ($request->filled('price_to')) {
            $q->where('price', '<=', (int) $request->input('price_to'));
        }

   
        $selected = $request->input('categories', []);

       
        if ((!is_array($selected) || count($selected) === 0) && $request->has('cats')) {
            $slugs = $request->input('cats', []);
            if (is_string($slugs)) $slugs = [$slugs];

            $selected = Category::query()
                ->whereIn('slug', $slugs)
                ->pluck('id')
                ->toArray();
        }

        if (is_array($selected) && count($selected) > 0) {
            $q->whereIn('category_id', array_map('intval', $selected));
        }

        $products = $q->paginate(12)->withQueryString();

        return view('catalog.catalog', compact('categories', 'products', 'selected'));
    }
}