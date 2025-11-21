<?php namespace App\Controllers\Shop;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\ProductModel;
use App\Models\UserModel; 
use CodeIgniter\Database\Exceptions\DatabaseException;



class Checkout extends BaseController
{
    // Konfigurasi Midtrans (di constructor agar selalu tersedia)
    public function __construct()
    {

        \Midtrans\Config::$serverKey = 'Mid-server-WFBRxUWAikVhFSiejgNOn9k-'; 
        \Midtrans\Config::$isProduction = false; // Set true jika sudah live
        \Midtrans\Config::$isSanitized = true;
        \Midtrans\Config::$is3ds = true;
    }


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
            // Pastikan produk ada dan harganya valid sebelum dihitung
            if ($product) {
                $total += $product['price'] * $item['quantity'];
            }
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
        $userModel = new UserModel(); // Inisiasi Model User

        $userId = session()->get('user_id');
        $user = $userModel->find($userId); // Ambil detail user
        
        $items = $cartModel->where('user_id', $userId)->findAll();

        if (empty($items) || !$user) {
             // Jika ini adalah AJAX request (Midtrans), kembalikan JSON error
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Keranjang kosong atau user tidak valid.']);
            }
            return redirect()->to('/cart')->with('error', 'Keranjang kosong atau user tidak valid.');
        }

        $address = $this->request->getPost('address');
        $paymentMethod = $this->request->getPost('payment_method');
        
        // ===================================
        // 1. HITUNG TOTAL & PREPARE DATA
        // ===================================
        $total = 0;
        $orderItemsData = [];
        $grossAmount = 0;
        
        foreach ($items as $item) {
            $product = $productModel->find($item['product_id']);
            if ($product) {
                $subtotal = $product['price'] * $item['quantity'];
                $grossAmount += $subtotal;
                
                $orderItemsData[] = [
                    'order_id' => 0, // Placeholder
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product['price']
                ];
            }
        }
        
        // ===================================
        // 2. TRANSAKSI DATABASE
        // ===================================
        $db = \Config\Database::connect();
        $db->transStart();
        $orderId = null;

        try {
            // Insert order utama
            $orderId = $orderModel->insert([
                'user_id' => $userId,
                'total' => $grossAmount,
                'status' => 'pending',
                'address' => $address,
                'payment_method' => $paymentMethod,
                'snap_token' => null, // Kolom ini akan diisi jika Midtrans
            ]);
            
            if (!$orderId) {
                throw new DatabaseException("Gagal menyimpan order utama.");
            }

            // Insert detail order
            foreach ($orderItemsData as $itemData) {
                $itemData['order_id'] = $orderId;
                $db->table('order_items')->insert($itemData);
            }

            // Kosongkan keranjang setelah checkout
            $cartModel->where('user_id', $userId)->delete();

            $db->transComplete();
            
        } catch (DatabaseException $e) {
            $db->transRollback();
            if ($this->request->isAJAX()) {
                return $this->response->setJSON(['status' => 'error', 'message' => 'Gagal menyimpan data pesanan: ' . $e->getMessage()]);
            }
            return redirect()->to('/checkout')->with('error', 'Terjadi kesalahan saat checkout.');
        }

        // ===================================
        // 3. LOGIKA PAYMENT
        // ===================================
        
        if ($paymentMethod === 'Midtrans') {
            
            // Item details untuk Midtrans (opsional, tapi disarankan)
            $midtransItems = array_map(function($item) use ($productModel) {
                $product = $productModel->find($item['product_id']);
                return [
                    'id' => $item['product_id'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'name' => $product['name'] ?? 'Product'
                ];
            }, $orderItemsData);

            $params = [
                'transaction_details' => [
                    'order_id' => $orderId,
                    'gross_amount' => $grossAmount,
                ],
                'customer_details' => [
                    'first_name' => $user['name'] ?? 'Customer',
                    'email' => $user['email'] ?? 'customer@example.com',
                ],
                'item_details' => $midtransItems,
            ];
            
            try {
                $snapToken = \Midtrans\Snap::getSnapToken($params);

                // Update order dengan Snap Token
                $orderModel->update($orderId, ['snap_token' => $snapToken]);
                
                // KEMBALIKAN JSON RESPONSE KE VIEW (karena dipanggil via AJAX)
                return $this->response->setJSON([
                    'status' => 'success',
                    'snapToken' => $snapToken,
                    'order_id' => $orderId
                ]);

            } catch (\Exception $e) {
                // Tangani error Midtrans
                // Jika Midtrans gagal, kita batalkan order yang sudah tersimpan
                $orderModel->delete($orderId); 
                
                return $this->response->setJSON([
                    'status' => 'error',
                    'message' => 'Gagal mendapatkan Midtrans Token: ' . $e->getMessage()
                ]);
            }

        } else {
            // --- LOGIKA PEMBAYARAN NON-MIDTRANS (COD/Transfer) ---

            // Jika non-Midtrans, redirect standar
            session()->setFlashdata('success', 'Pesanan Anda berhasil dibuat. Silakan selesaikan pembayaran.');
            return redirect()->to(base_url('orders/detail/' . $orderId));
        }
    }
}