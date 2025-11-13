<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\ProductModel;
use App\Models\UserModel;

class Orders extends BaseController
{
    public function index()
    {
        $orderModel = new OrderModel();
        $orders = $orderModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/orders/index', [
            'title' => 'Manajemen Pesanan',
            'orders' => $orders
        ]);
    }

    public function view($id)
    {
        $orderModel = new OrderModel();
        $itemModel = new OrderItemModel();
        $productModel = new ProductModel();
        $userModel = new UserModel();

        $order = $orderModel->find($id);
        if (!$order) {
            return redirect()->to('/admin/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $user = $userModel->find($order['user_id']);
        $items = $itemModel->where('order_id', $id)->findAll();
        foreach ($items as &$item) {
            $product = $productModel->find($item['product_id']);
            $item['product_name'] = $product['name'] ?? 'Produk Tidak Ditemukan';
        }

        return view('admin/orders/view', [
            'title' => 'Detail Pesanan',
            'order' => $order,
            'user' => $user,
            'items' => $items
        ]);
    }

    public function updateStatus($id)
    {
        $orderModel = new OrderModel();
        $status = $this->request->getPost('status');

        $orderModel->update($id, ['status' => $status]);
        return redirect()->to('/admin/orders/view/'.$id)->with('success', 'Status pesanan diperbarui.');
    }
}