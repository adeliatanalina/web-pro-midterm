<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerController extends Controller
{
    // Dashboard seller (pakai session sebagai storage sementara)
    public function dashboard()
    {
        $products = session('seller_products', []);   // ['id','name','price','category']
        $orders   = session('orders', []);            // dummy orders
        return view('seller.dashboard', compact('products','orders'));
    }

    // Tambah produk (simpen ke session dulu)
    public function storeProduct(Request $request)
    {
        $data = $request->validate([
            'name'     => ['required','string','max:150'],
            'price'    => ['required','numeric','min:0'],
            'category' => ['required','string','in:pastry,cake,bread,dessert-box'],
        ]);

        $products = session('seller_products', []);
        $nextId   = count($products) ? max(array_column($products,'id')) + 1 : 1;

        $products[] = [
            'id'       => $nextId,
            'name'     => $data['name'],
            'price'    => (float)$data['price'],
            'category' => $data['category'],
        ];

        session(['seller_products' => $products]);

        return back()->with('info', 'Product added!');
    }

    // Hapus produk
    public function destroyProduct($id)
    {
        $products = session('seller_products', []);
        $products = array_values(array_filter($products, fn($p) => (int)$p['id'] !== (int)$id));
        session(['seller_products' => $products]);

        return back()->with('info', 'Product removed.');
    }

    // Daftar order (dummy)
    public function orders()
    {
        $orders = session('orders', []);
        return view('seller.orders', compact('orders'));
    }
}
