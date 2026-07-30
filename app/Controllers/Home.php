<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Tangkap keyword dari parameter 'q' atau 'keyword'
        $keyword = $this->request->getGet('keyword') ?? $this->request->getGet('q');

        $filters = [
            'q'      => $keyword,
            'cat'    => $this->request->getGet('cat'),
            'min'    => $this->request->getGet('min'),
            'max'    => $this->request->getGet('max'),
            'sort'   => $this->request->getGet('sort'),
            'page'   => $this->request->getGet('page') ?? 1,
            'brand'  => $this->request->getGet('brand'),
            'stok'   => $this->request->getGet('stok'),
            'rating' => $this->request->getGet('rating'),
        ];

        // Contoh pemanggilan model untuk mengambil data produk berdasarkan keyword
        $productModel = new \App\Models\ProductModel();
        
        if (!empty($keyword)) {
            $productModel->like('nama_produk', $keyword)
                         ->orLike('deskripsi', $keyword);
        }

        // Ambil data produk (pastikan disesuaikan dengan relasi toko atau database kamu)
        $products = $productModel->findAll();

        return view('home/home', [
            'isLogin'  => session()->get('logged_in') ?? false,
            'user'     => session()->get('user_name'),
            'filters'  => $filters,
            'keyword'  => $keyword,
            'products' => $products, // Kirim variabel products ke view
        ]);
    }
}