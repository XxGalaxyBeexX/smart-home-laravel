<?php

// namespace App\Http\Controllers;

// use Illuminate\Http\Request;

// class AdminProductController extends Controller
// {
//     //
// }

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;






class AdminProductController extends Controller
{
    private function guardAdmin(): void
    {
        abort_unless(auth()->check(), 403);

        $adminEmail = env('ADMIN_EMAIL');
        abort_unless($adminEmail && auth()->user()->email === $adminEmail, 403);
    }

    public function index()
    {
        $this->guardAdmin();

        $products = Product::with('category')->orderByDesc('id')->paginate(20);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $this->guardAdmin();

        $categories = Category::orderBy('name')->get();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $this->guardAdmin();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'integer', 'min:0'],
            'old_price'   => ['nullable', 'integer', 'min:0'],
            'discount'    => ['nullable', 'integer', 'min:0', 'max:99'],
            'category_id' => ['required', 'exists:categories,id'],
            'image_path'  => ['nullable', 'string', 'max:255'],
            'in_stock'    => ['nullable'],
        ]);

        $data['in_stock'] = $request->has('in_stock');

        Product::create($data);

        return redirect()->route('admin.products.index')->with('ok', 'Товар добавлен');
    }

    public function edit(Product $product)
    {
        $this->guardAdmin();

        $categories = Category::orderBy('name')->get();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product)
    {
        $this->guardAdmin();

        $data = $request->validate([
            'name'        => ['required', 'string', 'max:255'],
            'price'       => ['required', 'integer', 'min:0'],
            'old_price'   => ['nullable', 'integer', 'min:0'],
            'discount'    => ['nullable', 'integer', 'min:0', 'max:99'],
            'category_id' => ['required', 'exists:categories,id'],
            'image_path'  => ['nullable', 'string', 'max:255'],
            'in_stock'    => ['nullable'],
        ]);

        $data['in_stock'] = $request->has('in_stock');

        $product->update($data);

        return redirect()->route('admin.products.index')->with('ok', 'Товар обновлён');
    }

    public function destroy(Product $product)
    {
        $this->guardAdmin();

        $product->delete();

        return redirect()->route('admin.products.index')->with('ok', 'Товар удалён');
        
    }

    // =========================
    // РЕДАКТОР КАРТОЧКИ ТОВАРА
    // =========================

    public function editCard(Product $product)
    {
        $this->guardAdmin();

        $card = [
            'images' => $product->card_images ?? [],
            'colors' => $product->card_colors ?? [],
            'specs'  => $product->card_specs ?? [],
        ];

        // файл: resources/views/admin/products/show.blade.php
        return view('admin.products.show', compact('product', 'card'));
    }

    public function updateCard(Request $request, Product $product)
    {
        $this->guardAdmin();

        $data = $request->validate([
            'images' => ['array'],
            'images.*' => ['nullable', 'string', 'max:255'],

            'specs' => ['array'],
            'specs.*' => ['nullable', 'string', 'max:255'],

            'colors_name' => ['array'],
            'colors_name.*' => ['nullable', 'string', 'max:50'],

            'colors_hex' => ['array'],
            'colors_hex.*' => ['nullable', 'string', 'max:20'],
        ]);

        $images = collect($data['images'] ?? [])
            ->map(fn($s) => trim((string)$s))
            ->filter()
            ->values()
            ->all();

        $specs = collect($data['specs'] ?? [])
            ->map(fn($s) => trim((string)$s))
            ->filter()
            ->values()
            ->all();

        $names = $data['colors_name'] ?? [];
        $hexes = $data['colors_hex'] ?? [];

        $colors = [];
        $max = max(count($names), count($hexes));

        for ($i = 0; $i < $max; $i++) {
            $name = trim((string)($names[$i] ?? ''));
            $hex  = trim((string)($hexes[$i] ?? ''));

            if ($name === '' && $hex === '') continue;
            if ($hex !== '' && $hex[0] !== '#') $hex = '#'.$hex;

            $colors[] = ['name' => $name, 'hex' => $hex];
        }

        $product->update([
            'card_images' => $images,
            'card_colors' => $colors,
            'card_specs'  => $specs,
        ]);

        return back()->with('ok', 'Карточка сохранена');
    }
}