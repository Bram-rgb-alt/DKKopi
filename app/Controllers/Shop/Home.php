<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $data = [
            'title' => 'Beranda | DKKopi',
            'products' => $productModel->findAll()
        ];
        return view('user/dashboard', $data);
    }
}