<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CartModel;
use App\Models\ProductModel;

class Cart extends BaseController
{
    protected $cartModel;
    protected $productModel;

    public function __construct()
    {
        $this->cartModel    = new CartModel();
        $this->productModel = new ProductModel();
    }

    // Menampilkan halaman keranjang belanja
    public function index()
    {
        $userId = session()->get('user_id');

        $carts = $this->cartModel->getCartByUser($userId);

        return view('user/cart/index', [
            'carts' => $carts
        ]);
    }

    // Menambahkan produk ke keranjang
    public function add()
    {
        $userId = session()->get('user_id');
        $productId = $this->request->getPost('product_id');
        $quantity = (int) ($this->request->getPost('quantity') ?? 1);

        $product = $this->productModel->find($productId);

        if (!$product) {
            return redirect()->back()->with('error', 'Produk tidak ditemukan.');
        }

        // Cek stok
        if ($product['stok_total'] < $quantity) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Cek apakah produk sudah ada di keranjang user ini
        $existingCart = $this->cartModel
            ->where('user_id', $userId)
            ->where('product_id', $productId)
            ->first();

        if ($existingCart) {
            // Update quantity jika sudah ada
            $newQuantity = $existingCart['quantity'] + $quantity;
            
            if ($product['stok_total'] < $newQuantity) {
                return redirect()->back()->with('error', 'Jumlah melebihi stok produk yang tersedia.');
            }

            $this->cartModel->update($existingCart['id'], ['quantity' => $newQuantity]);
        } else {
            // Insert baru jika belum ada
            $this->cartModel->insert([
                'user_id'    => $userId,
                'product_id' => $productId,
                'quantity'   => $quantity,
            ]);
        }

        return redirect()->back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    // Mengubah jumlah kuantitas di keranjang
    public function update($id)
    {
        $userId = session()->get('user_id');
        $quantity = (int) $this->request->getPost('quantity');

        $cart = $this->cartModel->find($id);

        if (!$cart || $cart['user_id'] != $userId) {
            return redirect()->to('/cart')->with('error', 'Item keranjang tidak ditemukan.');
        }

        if ($quantity <= 0) {
            $this->cartModel->delete($id);
            return redirect()->to('/cart')->with('success', 'Item dihapus dari keranjang.');
        }

        // Cek stok produk
        $product = $this->productModel->find($cart['product_id']);
        if ($product['stok_total'] < $quantity) {
            return redirect()->to('/cart')->with('error', 'Stok tidak mencukupi.');
        }

        $this->cartModel->update($id, ['quantity' => $quantity]);

        return redirect()->to('/cart')->with('success', 'Keranjang diperbarui.');
    }

    // Menghapus item dari keranjang
    public function delete($id)
    {
        $userId = session()->get('user_id');
        $cart = $this->cartModel->find($id);

        if (!$cart || $cart['user_id'] != $userId) {
            return redirect()->to('/cart')->with('error', 'Item tidak ditemukan.');
        }

        $this->cartModel->delete($id);

        return redirect()->to('/cart')->with('success', 'Produk dihapus dari keranjang.');
    }
}