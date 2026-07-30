<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\OrderModel;
use App\Models\OrderItemModel;
use App\Models\UserAddressModel;
use App\Models\PaymentModel;

class Orders extends BaseController
{
    // Mengaktifkan helper text agar fungsi random_string() bisa digunakan
    protected $helpers = ['text'];

    protected $cartModel;
    protected $orderModel;
    protected $orderItemModel;
    protected $addressModel;
    protected $paymentModel;
    protected $db;

    public function __construct()
    {
        $this->cartModel      = new CartModel();
        $this->orderModel     = new OrderModel();
        $this->orderItemModel = new OrderItemModel();
        $this->addressModel   = new UserAddressModel();
        $this->paymentModel   = new PaymentModel();
        $this->db             = \Config\Database::connect();
    }

    // Menampilkan halaman riwayat pesanan (Orders) pengguna beserta status pembayarannya
    public function index()
    {
        $userId = session()->get('user_id');

        // Ambil daftar pesanan milik user beserta nama toko dan status pembayarannya dari tabel payments
        $orders = $this->orderModel->select('orders.*, stores.nama_toko, payments.gateway as metode_pembayaran, payments.status_pembayaran')
            ->join('stores', 'stores.id = orders.store_id', 'left')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        // Ambil rincian item untuk setiap pesanan
        foreach ($orders as &$order) {
            $order['items'] = $this->orderItemModel->select('order_items.*, products.nama_produk, products.gambar')
                ->join('products', 'products.id = order_items.product_id', 'left')
                ->where('order_items.order_id', $order['id'])
                ->findAll();
        }

        return view('user/orders/index', [
            'orders' => $orders
        ]);
    }

    // Proses Checkout / Membuat Pesanan dari Keranjang dengan Multi-Store & Payment Terpisah
    public function checkout()
    {
        $userId = session()->get('user_id');

        // 1. Ambil item keranjang milik pengguna beserta data produk & tokonya
        $carts = $this->cartModel->select('carts.*, products.harga_min, products.store_id')
            ->join('products', 'products.id = carts.product_id', 'left')
            ->where('carts.user_id', $userId)
            ->findAll();

        if (empty($carts)) {
            return redirect()->to('/cart')->with('error', 'Keranjang belanja Anda kosong.');
        }

        // 2. Cek apakah pengguna sudah memiliki alamat utama
        $primaryAddress = $this->addressModel->where('user_id', $userId)->where('is_primary', 1)->first();

        if (!$primaryAddress) {
            return redirect()->to('/address')->with('error', 'Silakan tentukan alamat pengiriman utama terlebih dahulu sebelum checkout.');
        }

        // 3. Tangkap pilihan metode pembayaran dari form (cod / qris)
        $metodePembayaran = $this->request->getPost('metode_pembayaran') ?? 'cod';

        // 4. Kelompokkan item keranjang berdasarkan toko (Multi-Store Checkout)
        $groupedCarts = [];
        foreach ($carts as $item) {
            $groupedCarts[$item['store_id']][] = $item;
        }

        // Mulai database transaction untuk menjaga konsistensi data
        $this->db->transStart();

        try {
            foreach ($groupedCarts as $storeId => $items) {
                $totalHarga = 0;
                foreach ($items as $item) {
                    $totalHarga += $item['harga_min'] * $item['quantity'];
                }

                // Buat kode invoice unik
                $kodeInvoice = 'INV-' . date('Ymd') . '-' . strtoupper(random_string('alnum', 5));

                // A. Simpan ke tabel orders (Master Pesanan)
                $orderId = $this->orderModel->insert([
                    'user_id'         => $userId,
                    'store_id'        => $storeId,
                    'user_address_id' => $primaryAddress['id'],
                    'kode_invoice'    => $kodeInvoice,
                    'total_harga'     => $totalHarga,
                    'status'          => 'pending',
                ], true);

                // B. Simpan rincian produk ke tabel order_items & Kurangi Stok Produk Otomatis
                foreach ($items as $item) {
                    $this->orderItemModel->insert([
                        'order_id'   => $orderId,
                        'product_id' => $item['product_id'],
                        'quantity'   => $item['quantity'],
                        'harga'      => $item['harga_min'],
                    ]);

                    // 🔥 Mengurangi stok produk di tabel products secara otomatis
                    $this->db->table('products')
                        ->where('id', $item['product_id'])
                        ->set('stok_total', 'stok_total - ' . $item['quantity'], false)
                        ->update();
                }

                // C. Simpan data keuangan ke tabel payments (Pembayaran Terpisah)
                $statusBayar = ($metodePembayaran === 'cod') ? 'unpaid' : 'pending';
                $this->paymentModel->insert([
                    'order_id'          => $orderId,
                    'gateway'           => $metodePembayaran,
                    'jumlah_bayar'      => $totalHarga,
                    'status_pembayaran' => $statusBayar,
                ]);
            }

            // 5. Kosongkan keranjang belanja setelah berhasil checkout
            $this->cartModel->where('user_id', $userId)->delete();

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->to('/cart')->with('error', 'Terjadi kesalahan saat memproses pesanan.');
            }

            return redirect()->to('/orders')->with('success', 'Pesanan berhasil dibuat! Silakan selesaikan pembayaran.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/cart')->with('error', 'Gagal memproses pesanan: ' . $e->getMessage());
        }
    }

    // Membatalkan Pesanan
    public function cancel($id)
    {
        $userId = session()->get('user_id');

        // 1. Cari pesanan berdasarkan ID dan pastikan milik user yang sedang login
        $order = $this->orderModel->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        // 2. Cek apakah pesanan masih bisa dibatalkan (misal: status masih pending)
        if ($order['status'] !== 'pending') {
            return redirect()->to('/orders')->with('error', 'Pesanan sudah diproses atau dikirim, tidak dapat dibatalkan.');
        }

        $this->db->transStart();

        try {
            // A. Update status pesanan menjadi 'dibatalkan'
            $this->orderModel->update($id, [
                'status' => 'dibatalkan'
            ]);

            // B. Update status pembayaran di tabel payments menjadi 'failed'
            $this->paymentModel->where('order_id', $id)->set([
                'status_pembayaran' => 'failed'
            ])->update();

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->to('/orders')->with('error', 'Gagal membatalkan pesanan.');
            }

            return redirect()->to('/orders')->with('success', 'Pesanan berhasil dibatalkan.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/orders')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    // Simulasi Membayar QRIS (Mengubah status menjadi success / selesai)
    public function payQris($id)
    {
        $userId = session()->get('user_id');

        // Pastikan pesanan milik user yang sedang login
        $order = $this->orderModel->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $this->db->transStart();

        try {
            // A. Update status pembayaran di tabel payments menjadi 'success'
            $this->paymentModel->where('order_id', $id)->set([
                'status_pembayaran' => 'success'
            ])->update();

            // B. Update status pesanan di tabel orders menjadi 'diproses'
            $this->orderModel->update($id, [
                'status' => 'diproses'
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->to('/orders')->with('error', 'Gagal memproses simulasi pembayaran.');
            }

            return redirect()->to('/orders')->with('success', 'Pembayaran QRIS Berhasil! Pesanan kamu sedang diproses.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/orders')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

   // Menampilkan daftar pesanan yang masuk ke toko milik penjual yang sedang login
    public function storeOrders()
    {
        $userId = session()->get('user_id');

        // 1. Ambil toko yang dimiliki oleh user yang sedang login
        $store = $this->db->table('stores')->where('user_id', $userId)->get()->getRowArray();

        if (!$store) {
            return redirect()->to('/store/create')->with('error', 'Anda harus mendaftarkan toko terlebih dahulu.');
        }

        $storeId = $store['id'];

        // 2. Ambil daftar pesanan (Menggunakan 'users.name' dan 'user_addresses.telepon as no_hp')
        $orders = $this->orderModel->select('orders.*, users.name as nama_pembeli, payments.gateway as metode_pembayaran, payments.status_pembayaran, user_addresses.alamat_lengkap, user_addresses.telepon as no_hp, user_addresses.nama_penerima')
            ->join('users', 'users.id = orders.user_id', 'left')
            ->join('payments', 'payments.order_id = orders.id', 'left')
            ->join('user_addresses', 'user_addresses.id = orders.user_address_id', 'left')
            ->where('orders.store_id', $storeId)
            ->orderBy('orders.id', 'DESC')
            ->findAll();

        // 3. Ambil rincian item produk untuk setiap pesanan
        foreach ($orders as &$order) {
            $order['items'] = $this->orderItemModel->select('order_items.*, products.nama_produk, products.gambar')
                ->join('products', 'products.id = order_items.product_id', 'left')
                ->where('order_items.order_id', $order['id'])
                ->findAll();
        }

        return view('store/orders/index', [
            'orders' => $orders,
            'store'  => $store
        ]);
    }

    // Penjual memperbarui status pesanan (diproses -> dikirim)
    public function updateStatus($id)
    {
        $userId = session()->get('user_id');

        // Pastikan toko adalah milik penjual ini
        $store = $this->db->table('stores')->where('user_id', $userId)->get()->getRowArray();
        if (!$store) {
            return redirect()->to('/store')->with('error', 'Akses ditolak.');
        }

        $order = $this->orderModel->where('id', $id)->where('store_id', $store['id'])->first();
        if (!$order) {
            return redirect()->to('/store/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $statusBaru = $this->request->getPost('status');
        
        // Penjual hanya boleh mengubah ke status berikut (tanpa 'selesai')
        $allowedStatus = ['pending', 'diproses', 'dikirim', 'dibatalkan'];

        if (!in_array($statusBaru, $allowedStatus)) {
            return redirect()->to('/store/orders')->with('error', 'Status tidak valid untuk penjual.');
        }

        // Update status pesanan
        $this->orderModel->update($id, ['status' => $statusBaru]);

        return redirect()->to('/store/orders')->with('success', 'Status pesanan berhasil diperbarui menjadi: ' . strtoupper($statusBaru));
    }
    
    // Pembeli mengkonfirmasi pesanan selesai
    public function completeOrder($id)
    {
        $userId = session()->get('user_id');

        // Pastikan pesanan milik user yang sedang login dan statusnya sudah 'dikirim'
        $order = $this->orderModel->where('id', $id)
            ->where('user_id', $userId)
            ->first();

        if (!$order) {
            return redirect()->to('/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        if ($order['status'] !== 'dikirim') {
            return redirect()->to('/orders')->with('error', 'Pesanan hanya dapat diselesaikan jika sudah dikirim oleh penjual.');
        }

        // Update status pesanan menjadi 'selesai'
        $this->orderModel->update($id, [
            'status' => 'selesai'
        ]);

        return redirect()->to('/orders')->with('success', 'Pesanan selesai! Terima kasih sudah berbelanja.');
    }

    // Penjual mengkonfirmasi pembayaran COD sudah diterima dari kurir
    public function payCod($id)
    {
        $userId = session()->get('user_id');

        // Pastikan toko adalah milik penjual ini
        $store = $this->db->table('stores')->where('user_id', $userId)->get()->getRowArray();
        if (!$store) {
            return redirect()->to('/store')->with('error', 'Akses ditolak.');
        }

        $order = $this->orderModel->where('id', $id)->where('store_id', $store['id'])->first();
        if (!$order) {
            return redirect()->to('/store/orders')->with('error', 'Pesanan tidak ditemukan.');
        }

        $this->db->transStart();

        try {
            // A. Update status pembayaran di tabel payments menjadi 'success'
            $this->paymentModel->where('order_id', $id)->set([
                'status_pembayaran' => 'success'
            ])->update();

            // B. Opsional: Update status pesanan jika masih pending/diproses
            // Misalnya disesuaikan dengan alur toko Anda
            $this->orderModel->update($id, [
                'status' => 'diproses' // atau langsung 'dikirim' / 'selesai' sesuai kebutuhan
            ]);

            $this->db->transComplete();

            if ($this->db->transStatus() === false) {
                return redirect()->to('/store/orders')->with('error', 'Gagal memperbarui status pembayaran COD.');
            }

            return redirect()->to('/store/orders')->with('success', 'Konfirmasi pembayaran COD berhasil! Pembayaran dicatat lunas.');
        } catch (\Exception $e) {
            $this->db->transRollback();
            return redirect()->to('/store/orders')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}