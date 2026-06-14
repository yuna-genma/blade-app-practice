<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $pageTitle = '商品一覧';
        $products = [
            ['name' => 'ノートパソコン', 'category' => '電子機器', 'price' => 89800, 'stock' => 1],
            ['name' => 'ワイヤレスマウス', 'category' => '周辺機器', 'price' => 3980, 'stock' => 1],
            ['name' => 'USBハブ', 'category' => '周辺機器', 'price' => 2480, 'stock' => 0],
        ];
        $lastUpdated = now();

        return view('products.index', [
            'pageTitle' => $pageTitle,
            'products' => $products,
            'lastUpdated' => $lastUpdated,
        ]);
    }
}
