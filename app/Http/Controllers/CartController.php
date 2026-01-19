<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller


{
    
    private function getCartQtyMap(Request $request): array
    {
        $cart = $request->session()->get('cart', []);


        $qtyMap = [];
        foreach ($cart as $id => $value) {
            if (is_array($value) && isset($value['qty'])) {
                $qtyMap[(int)$id] = (int)$value['qty'];
            } else {
                $qtyMap[(int)$id] = (int)$value;
            }
        }

        return $qtyMap;
    }

    private function putCartQtyMap(Request $request, array $qtyMap): void
    {
        $request->session()->put('cart', $qtyMap);
    }

private function promoDeals(): array
{
   return [
    [
        'id' => 2,
        'name' => 'Яндекс Станция Лайт 2',
        'price' => 4990,
        'old_price' => 5590,
        'discount' => 10,
        'img' => 'images/assets/acsii/acsii1tovarAlice.png',
        'in_stock' => true,
    ],
    [
        'id' => 3,
        'name' => 'Термостат HomeTemp Pro',
        'price' => 7665,
        'old_price' => 9019,
        'discount' => 15,
        'img' => 'images/assets/acsii/acsii2tovarTermostat.png',
        'in_stock' => true,
    ],
    [
        'id' => 4,
        'name' => 'Камера SecureCam 2K',
        'price' => 3990,
        'old_price' => 4160,
        'discount' => 4,
        'img' => 'images/assets/acsii/acsii3tovarCaMera.png',
        'in_stock' => true,
    ],
    [
        'id' => 5,
        'name' => 'Умная розетка Яндекс',
        'price' => 1199,
        'old_price' => 1262,
        'discount' => 5,
        'img' => 'images/assets/acsii/acsii4tovarRazetka.png',
        'in_stock' => true,
    ],
];
}
    public function index(Request $request)
    {
        $qtyMap = $this->getCartQtyMap($request);

        $count = 0;
        $total = 0;


        if (empty($qtyMap)) {
            $recommended = $this->promoDeals();
            $cart = []; 
            return view('cart.cart', compact('cart', 'count', 'total', 'recommended'));
        }

        $ids = array_keys($qtyMap);

        // Берём товары из БД
        $products = Product::query()
            ->whereIn('id', $ids)
            ->get()
            ->keyBy('id');

        $cart = [];
        foreach ($qtyMap as $id => $qty) {
            if ($qty <= 0) continue;
            if (!isset($products[$id])) continue;

            $p = $products[$id];

            $cart[$id] = [
                'id' => $p->id,
                'name' => $p->name,
                'price' => (int)$p->price,
                'old_price' => (int)($p->old_price ?? 0),
                'discount' => (int)($p->discount ?? 0),
                'img' => $p->image_path ?? null,  
                'in_stock' => (bool)($p->in_stock ?? true),
                'qty' => (int)$qty,
            ];

            $count += (int)$qty;
            $total += ((int)$p->price) * (int)$qty;
        }

        $recommended = $this->promoDeals();

        return view('cart.cart', compact('cart', 'count', 'total', 'recommended'));
    }

    public function add(Request $request, int $id)
    {
       
        Product::findOrFail($id);

        $qtyMap = $this->getCartQtyMap($request);
        $qtyMap[$id] = ($qtyMap[$id] ?? 0) + 1;

        $this->putCartQtyMap($request, $qtyMap);

        return back();
    }

    public function remove(Request $request, int $id)
    {
        $qtyMap = $this->getCartQtyMap($request);
        unset($qtyMap[$id]);

        $this->putCartQtyMap($request, $qtyMap);

        return back();
    }

    public function clear(Request $request)
    {
        $request->session()->forget('cart');
        return back();
    }

    public function checkout(Request $request)
    {
        return back()->with('ok', 'Оформление пока в разработке :)');
    }
}
