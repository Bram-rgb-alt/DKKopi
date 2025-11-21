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

    public function edit($id)
    {
        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        $data = [
            'title' => 'Edit Produk',
            'products' => $product
        ];
        return view('admin/product_edit', $data);
    }

    public function update($id)
    {
        $rules = [
            'name'  => 'required',
            'price' => 'required|decimal',
            'stock' => 'required|integer',
            'image' => 'max_size[image,2048]|is_image[image]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid');
        }

        $model = new ProductModel();
        $product = $model->find($id);

        if (!$product) {
            return redirect()->to('/admin/products')->with('error', 'Produk tidak ditemukan.');
        }

        // Cek apakah ada file gambar baru yang diupload
        $file = $this->request->getFile('image');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Buat nama file acak agar tidak bentrok
            $newName = $file->getRandomName();
            // Pindahkan ke folder public/uploads/products/
            $file->move('uploads/products', $newName);
            // Hapus gambar lama jika ada
            if ($product['image'] && file_exists($product['image'])) {
                unlink($product['image']);
            }
            // Update path gambar di database
            $product['image'] = 'uploads/products/' . $newName;
        }

        // Update data produk
        $product['name'] = $this->request->getPost('name');
        $product['price'] = $this->request->getPost('price');
        $product['stock'] = $this->request->getPost('stock');
        $product['description'] = $this->request->getPost('description');

        $model->save($product);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function store()
    {
        $rules = [
            'name'  => 'required',
            'price' => 'required|decimal',
            'stock' => 'required|integer',
            'image' => 'uploaded[image]|max_size[image,2048]|is_image[image]'
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', 'Input tidak valid');
        }

        $model = new ProductModel();

        // Ambil file gambar
        $file = $this->request->getFile('image');
        $imgPath = null;

        if ($file && $file->isValid() && !$file->hasMoved()) {
            // Buat nama file acak agar tidak bentrok
            $newName = $file->getRandomName();

            // Pindahkan ke folder public/uploads/products/
            $file->move('uploads/products', $newName);

            // Simpan path relatif ke database
            $imgPath = 'uploads/products/' . $newName;
        }

        // Simpan data ke database (gunakan $imgPath, bukan getPost('image'))
        $data = [
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'stock'       => $this->request->getPost('stock'),
            'description' => $this->request->getPost('description'),
            'image'       => $imgPath, // <- ini yang penting diganti   
        ];

        $model->save($data);

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $model->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk dihapus.');
    }

    
}