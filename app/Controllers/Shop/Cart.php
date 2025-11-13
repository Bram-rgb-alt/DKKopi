<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;

class Cart extends BaseController
{
    public function index()
    {
        $cartModel = new CartModel();
        $productModel = new ProductModel();
        $userId = session()->get('user_id');

        $items = $cartModel->where('user_id', $userId)->findAll();
        $cart = [];
        $total = 0;

        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);
            if ($product) {
                $product['quantity'] = $item['quantity'];
                $product['subtotal'] = $product['price'] * $item['quantity'];
                $total += $product['subtotal'];
                $cart[] = $product;
            }
        }

        return view('shop/cart', [
            'title' => 'Keranjang Belanja',
            'cart' => $cart,
            'total' => $total
        ]);
    }

    public function add($productId)
    {
        $userId = session()->get('user_id');
        $cartModel = new CartModel();

        $existing = $cartModel->where(['user_id' => $userId, 'product_id' => $productId])->first();
        if ($existing) {
            $cartModel->update($existing['id'], ['quantity' => $existing['quantity'] + 1]);
        } else {
            $cartModel->insert(['user_id' => $userId, 'product_id' => $productId, 'quantity' => 1]);
        }

        return redirect()->to('/cart')->with('success', 'Produk ditambahkan ke keranjang.');
    }

    public function remove($productId)
    {
        $userId = session()->get('user_id');
        $cartModel = new CartModel();
        $cartModel->where(['user_id' => $userId, 'product_id' => $productId])->delete();

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }
}