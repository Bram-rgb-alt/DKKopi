<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use CodeIgniter\Database\Exceptions\DatabaseException;

class Checkout extends BaseController
{
    public function index()
    {
        $cartModel = new CartModel();
        $productModel = new ProductModel();
        $userId = session()->get('user_id');
        $items = $cartModel->where('user_id', $userId)->findAll();

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang Anda kosong.');
        }

        $total = 0;
        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);
            $total += $product['price'] * $item['quantity'];
        }

        return view('shop/checkout', [
            'title' => 'Checkout',
            'total' => $total
        ]);
    }

    public function process()
    {
        $cartModel = new CartModel();
        $orderModel = new OrderModel();
        $productModel = new ProductModel();

        $userId = session()->get('user_id');
        $items = $cartModel->where('user_id', $userId)->findAll();

        if (empty($items)) {
            return redirect()->to('/cart')->with('error', 'Keranjang kosong.');
        }

        $address = $this->request->getPost('address');
        $payment = $this->request->getPost('payment_method');

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            $total = 0;
            foreach ($items as $item) {
                $product = $productModel->find($item['product_id']);
                $total += $product['price'] * $item['quantity'];
            }

            // Insert order utama
            $orderId = $orderModel->insert([
                'user_id' => $userId,
                'total' => $total,
                'status' => 'pending',
                'address' => $address,
                'payment_method' => $payment
            ]);

            // Insert detail order
            foreach ($items as $item) {
                $product = $productModel->find($item['product_id']);
                $db->table('order_items')->insert([
                    'order_id' => $orderId,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product['price']
                ]);
            }

            // Kosongkan keranjang setelah checkout
            $cartModel->where('user_id', $userId)->delete();

            $db->transComplete();

            return view('shop/order_success', ['title' => 'Pesanan Berhasil']);
        } catch (DatabaseException $e) {
            $db->transRollback();
            return redirect()->to('/checkout')->with('error', 'Terjadi kesalahan saat checkout.');
        }
    }
}