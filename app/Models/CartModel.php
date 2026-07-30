<?php

namespace App\Models;

use CodeIgniter\Model;

class CartModel extends Model
{
    protected $table            = 'carts';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;

    protected $allowedFields = [
        'user_id',
        'product_id',
        'quantity',
    ];

    protected $useTimestamps = true;
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Mengambil data keranjang beserta detail produk dan tokonya
    public function getCartByUser($userId)
    {
        return $this->select('carts.*, products.nama_produk, products.slug, products.gambar, products.harga_min, products.harga_max, products.stok_total, stores.nama_toko, stores.id as store_id')
            ->join('products', 'products.id = carts.product_id', 'inner')
            ->join('stores', 'stores.id = products.store_id', 'inner')
            ->where('carts.user_id', $userId)
            ->findAll();
    }
}