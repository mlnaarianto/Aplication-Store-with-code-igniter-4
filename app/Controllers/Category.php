<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ProductModel;

class Category extends BaseController
{
    public function show($slug)
    {
        $categoryModel = new CategoryModel();
        $productModel  = new ProductModel();

        // Ambil data sub-kategori berdasarkan slug
        $category = $categoryModel->where('slug', $slug)->first();

        if (!$category) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound("Kategori tidak ditemukan");
        }

        // Ambil produk yang terhubung dengan kategori ini
        $products = $productModel->select('products.*, categories.nama as category_nama, parents.nama as parent_nama, stores.nama_toko')
            ->join('categories', 'categories.id = products.category_id', 'left')
            ->join('parents', 'parents.id = categories.parent_id', 'left')
            ->join('stores', 'stores.id = products.store_id', 'left')
            ->where('products.category_id', $category['id'])
            ->findAll();

        return view('user/category/show', [
            'category' => $category,
            'products' => $products
        ]);
    }
}