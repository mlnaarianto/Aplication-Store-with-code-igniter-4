<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ProductModel;
use App\Models\StoreModel;
use App\Models\ParentModel;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\CategoryModel;

class Products extends BaseController
{
    protected $productModel;
    protected $storeModel;
    protected $parentModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel  = new ProductModel();
        $this->storeModel    = new StoreModel();
        $this->parentModel   = new ParentModel();
        $this->categoryModel = new CategoryModel();
    }

    public function create()
    {
        $store = $this->storeModel->where('user_id', session('user_id'))->first();

        if (!$store) {
            return redirect()->to('/store')->with('error', 'Buat toko dulu');
        }

        return view('product/create', [
            'parents'    => $this->parentModel->orderBy('nama', 'ASC')->findAll(),
            'categories' => $this->categoryModel->orderBy('nama', 'ASC')->findAll()
        ]);
    }

    public function store()
    {
        $store = $this->storeModel->where('user_id', session('user_id'))->first();

        if (!$store) {
            return redirect()->to('/store')->with('error', 'Buat toko dulu');
        }

        $nama = $this->request->getPost('nama_produk');

        // Generate Slug
        $baseSlug = url_title($nama, '-', true);
        $slug = $baseSlug;
        $i = 1;
        while ($this->productModel->where('slug', $slug)->countAllResults() > 0) {
            $slug = $baseSlug . '-' . $i++;
        }

        // Handle Upload Gambar
        $namaGambar = null;
        $fileGambar = $this->request->getFile('gambar');
        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(WRITEPATH . 'uploads/products', $namaGambar);
        }

        $this->productModel->save([
            'store_id'     => $store['id'],
            'category_id'  => $this->request->getPost('category_id') ?: null,
            'nama_produk'  => $nama,
            'slug'         => $slug,
            'deskripsi'    => $this->request->getPost('deskripsi'),
            'gambar'       => $namaGambar,
            'harga_min'    => $this->request->getPost('harga_min'),
            'harga_max'    => $this->request->getPost('harga_max'),
            'stok_total'   => $this->request->getPost('stok_total'),
            'berat'        => $this->request->getPost('berat'),
            'kondisi'      => $this->request->getPost('kondisi'),
            'status'       => 'aktif',
        ]);

        return redirect()->to('/store')->with('success', 'Produk berhasil ditambahkan');
    }

    public function edit($id)
    {
        $product = $this->productModel->find($id);
        $store = $this->storeModel->where('user_id', session('user_id'))->first();

        if (!$product || !$store || $product['store_id'] != $store['id']) {
            return redirect()->to('/store')->with('error', 'Akses ditolak');
        }

        return view('product/edit', [
            'product'    => $product,
            'parents'    => $this->parentModel->orderBy('nama', 'ASC')->findAll(),
            'categories' => $this->categoryModel->orderBy('nama', 'ASC')->findAll()
        ]);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        $store = $this->storeModel->where('user_id', session('user_id'))->first();

        if (!$product || !$store || $product['store_id'] != $store['id']) {
            return redirect()->to('/store')->with('error', 'Akses ditolak');
        }

        $nama = $this->request->getPost('nama_produk');

        // Generate Slug
        $baseSlug = url_title($nama, '-', true);
        $slug = $baseSlug;
        $i = 1;
        while ($this->productModel->where('slug', $slug)->where('id !=', $id)->countAllResults() > 0) {
            $slug = $baseSlug . '-' . $i++;
        }

        $namaGambar = $product['gambar'];
        $fileGambar = $this->request->getFile('gambar');

        if ($fileGambar && $fileGambar->isValid() && !$fileGambar->hasMoved()) {
            // Hapus gambar lama jika ada
            if (!empty($product['gambar']) && file_exists(WRITEPATH . 'uploads/products/' . $product['gambar'])) {
                unlink(WRITEPATH . 'uploads/products/' . $product['gambar']);
            }
            $namaGambar = $fileGambar->getRandomName();
            $fileGambar->move(WRITEPATH . 'uploads/products', $namaGambar);
        }

        $this->productModel->update($id, [
            'category_id' => $this->request->getPost('category_id') ?: null,
            'nama_produk' => $nama,
            'slug'        => $slug,
            'deskripsi'   => $this->request->getPost('deskripsi'),
            'gambar'      => $namaGambar,
            'harga_min'   => $this->request->getPost('harga_min'),
            'harga_max'   => $this->request->getPost('harga_max'),
            'stok_total'  => $this->request->getPost('stok_total'),
            'berat'       => $this->request->getPost('berat'),
            'kondisi'     => $this->request->getPost('kondisi'),
        ]);

        return redirect()->to('/store')->with('success', 'Produk berhasil diupdate');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        $store = $this->storeModel->where('user_id', session('user_id'))->first();

        if (!$product || !$store || $product['store_id'] != $store['id']) {
            return redirect()->to('/store')->with('error', 'Akses ditolak');
        }

        // Hapus file gambar fisik
        if (!empty($product['gambar']) && file_exists(WRITEPATH . 'uploads/products/' . $product['gambar'])) {
            unlink(WRITEPATH . 'uploads/products/' . $product['gambar']);
        }

        $this->productModel->delete($id);

        return redirect()->to('/store')->with('success', 'Produk berhasil dihapus');
    }

    // ================= RENDER GAMBAR PRODUK =================
    public function image($filename)
    {
        $path = WRITEPATH . 'uploads/products/' . $filename;

        if (!file_exists($path)) {
            throw \CodeIgniter\Exceptions\PageNotFoundException::forPageNotFound();
        }

        $mime = mime_content_type($path);
        return $this->response
            ->setHeader('Content-Type', $mime)
            ->setBody(file_get_contents($path));
    }
}