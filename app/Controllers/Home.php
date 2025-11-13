<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Home extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data = [
            'title' => 'Beranda | DKKopi',
            'products' => $model->orderBy('created_at', 'DESC')->findAll()
        ];
        return view('shop/home', $data);
    }
}