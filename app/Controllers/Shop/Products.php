<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();

        // Ambil semua produk (bisa diurutkan terbaru)
        $products = $productModel->orderBy('created_at', 'DESC')->findAll();

        $data = [
            'title' => 'Produk Kami | DKKopi',
            'products' => $products
        ];

        return view('shop/products', $data);
    }

    public function detail($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (! $product) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Produk tidak ditemukan");
        }

        $data = [
            'title' => $product['name'] . ' | DKKopi',
            'product' => $product
        ];

        return view('shop/product_detail', $data);
    }
}