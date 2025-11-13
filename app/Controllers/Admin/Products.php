<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\ProductModel;

class Products extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data = [
            'title' => 'Manage Products',
            'products' => $model->findAll()
        ];
        return view('admin/products', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Produk'];
        return view('admin/product_form', $data);
    }

    public function store()
    {
        $rules = [
            'name'  => 'required',
            'price' => 'required|decimal',
            'stock' => 'required|integer',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid');
        }
        
        

        $model = new ProductModel();
        $data = [
            'name' => $this->request->getPost('name'),
            'price' => $this->request->getPost('price'),
            'stock' => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image' => $this->request->getPost('image')
            
        ];
        $model->save($data);

        return redirect()->to('/admin/products')->with('success','Produk ditambahkan.');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $model->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }
}