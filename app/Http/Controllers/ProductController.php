<?php

namespace App\Http\Controllers;

use App\Models\Product;

class ProductController extends Controller
{
    public function show(int $id)
    {
        // Берем товар из БД (если нет — 404)
        $product = Product::findOrFail($id);

        // ГАЛЕРЕЯ:
        // Если когда-то добавишь в БД JSON-галерею — можно будет использовать её.
        // Пока: если есть image_path — дублируем как 4 картинки.
        $main = $product->image_path ?: 'images/assets/acsii/acsii1tovarAlice.png';
        $images = array_values(array_filter([
            $main,
            $main,
            $main,
            $main,
        ]));

        // Цвета (пока просто UI-переключатель)
        $colors = [
            ['key' => 'black', 'label' => 'Черный'],
            ['key' => 'pink',  'label' => 'Розовый'],
            ['key' => 'white', 'label' => 'Белый'],
            ['key' => 'blue',  'label' => 'Синий'],
        ];

        // Характеристики (пока статикой, потом можно вынести в БД)
        $specs = [
            'Умное устройство для умного дома',
            'Подключение: Wi-Fi / Bluetooth',
            'Питание: USB-C',
            'Управление: через приложение',
        ];

        // Рекомендации (как твои “Акции” с главной, но заголовок “Рекомендуем”)
        $recommended = [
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

        return view('show', compact('product', 'images', 'colors', 'specs', 'recommended'));
    }
}
