<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $userId = session()->get('user_id');

        $orders = $orderModel
            ->where('user_id', $userId)
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('shop/orders', [
            'title' => 'Riwayat Pesanan Saya',
            'orders' => $orders
        ]);
    }

    public function detail($id)
    {
        $orderModel = new OrderModel();
        $itemModel = new OrderItemModel();
        $productModel = new ProductModel();
        $userId = session()->get('user_id');

        $order = $orderModel->where(['id' => $id, 'user_id' => $userId])->first();
        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $items = $itemModel->where('order_id', $id)->findAll();
        foreach ($items as &$item) {
            $product = $productModel->find($item['product_id']);
            $item['product_name'] = $product['name'] ?? 'Produk Tidak Ditemukan';
        }

        return view('shop/order_detail', [
            'title' => 'Detail Pesanan',
            'order' => $order,
            'items' => $items
        ]);
    }

    public function complete($id)
    {
        $orderModel = new OrderModel();
        $order = $orderModel->where('id', $id)
                            ->where('user_id', session()->get('user_id'))
                            ->first();

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'shipped') {
            return redirect()->to('/orders')->with('error', 'Pesanan belum dikirim.');
        }

        $orderModel->update($id, ['status' => 'completed']);
        return redirect()->to('/orders')->with('success', 'Pesanan berhasil dikonfirmasi selesai.');
    }


}