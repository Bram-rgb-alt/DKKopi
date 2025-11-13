<?php namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\UserModel;
use App\Models\ProductModel;
use App\Models\OrderModel;
use CodeIgniter\Database\BaseConnection;

class Dashboard extends BaseController
{
    protected $db;
    protected $userModel;
    protected $productModel;
    protected $orderModel;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
        $this->userModel = new UserModel();
        $this->productModel = new ProductModel();
        $this->orderModel = new OrderModel();
    }

    public function index()
    {
        // Statistik utama
        $userCount    = $this->userModel->countAllResults();
        $productCount = $this->productModel->countAllResults();
        $orderCount   = $this->orderModel->countAllResults();

        $totalRevenue = $this->orderModel
            ->selectSum('total')
            ->where('status !=', 'cancelled')
            ->first()['total'] ?? 0;

        // Pesanan terbaru
        $latestOrders = $this->orderModel
            ->orderBy('created_at', 'DESC')
            ->limit(5)
            ->findAll();

        // Grafik penjualan (7 hari terakhir)
        $salesData = $this->db->query("
            SELECT DATE(created_at) as date, SUM(total) as total
            FROM orders
            WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
            GROUP BY DATE(created_at)
            ORDER BY DATE(created_at)
        ")->getResultArray();

        // Format data untuk Chart.js
        $labels = [];
        $totals = [];
        foreach ($salesData as $s) {
            $labels[] = date('d M', strtotime($s['date']));
            $totals[] = (float) $s['total'];
        }

        $data = [
            'title' => 'Admin Dashboard',
            'userCount' => $userCount,
            'productCount' => $productCount,
            'orderCount' => $orderCount,
            'totalRevenue' => $totalRevenue,
            'latestOrders' => $latestOrders,
            'labels' => json_encode($labels),
            'totals' => json_encode($totals)
        ];

        return view('admin/dashboard', $data);
    }
}