<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\CategoryModel;
use App\Models\ParentModel;

class Categories extends BaseController
{
    protected $categoryModel;
    protected $parentModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
        $this->parentModel   = new ParentModel();
    }

    /**
     * Tampilkan daftar sub-kategori (beserta nama parent-nya)
     */
    public function index()
    {
        $categories = $this->categoryModel->getCategoriesWithParent();

        return view('admin/categories/index', [
            'categories' => $categories
        ]);
    }

    /**
     * Form tambah sub-kategori
     */
    public function create()
    {
        // Ambil data parent untuk dipilih di dropdown form
        $parents = $this->parentModel->orderBy('nama', 'ASC')->findAll();

        return view('admin/categories/create', [
            'parents' => $parents
        ]);
    }

    /**
     * Proses simpan sub-kategori
     */
    public function store()
    {
        $rules = [
            'parent_id' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Kategori utama (parent) wajib dipilih.',
                    'numeric'  => 'Format parent tidak valid.'
                ]
            ],
            'nama' => [
                'rules'  => 'required|min_length[3]|is_unique[categories.nama]',
                'errors' => [
                    'required'   => 'Nama sub-kategori wajib diisi.',
                    'min_length' => 'Nama sub-kategori minimal 3 karakter.',
                    'is_unique'  => 'Nama sub-kategori sudah digunakan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $nama = $this->request->getPost('nama');
        $slug = url_title($nama, '-', true);

        $this->categoryModel->insert([
            'parent_id' => $this->request->getPost('parent_id'),
            'nama'      => $nama,
            'slug'      => $slug
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Sub-kategori berhasil ditambahkan.');
    }

    /**
     * Form edit sub-kategori
     */
    public function edit($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Sub-kategori tidak ditemukan.');
        }

        $parents = $this->parentModel->orderBy('nama', 'ASC')->findAll();

        return view('admin/categories/edit', [
            'category' => $category,
            'parents'  => $parents
        ]);
    }

    /**
     * Proses update sub-kategori
     */
    public function update($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Sub-kategori tidak ditemukan.');
        }

        $rules = [
            'parent_id' => [
                'rules'  => 'required|numeric',
                'errors' => [
                    'required' => 'Kategori utama (parent) wajib dipilih.',
                    'numeric'  => 'Format parent tidak valid.'
                ]
            ],
            'nama' => [
                'rules'  => "required|min_length[3]|is_unique[categories.nama,id,{$id}]",
                'errors' => [
                    'required'   => 'Nama sub-kategori wajib diisi.',
                    'min_length' => 'Nama sub-kategori minimal 3 karakter.',
                    'is_unique'  => 'Nama sub-kategori sudah digunakan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $nama = $this->request->getPost('nama');
        $slug = url_title($nama, '-', true);

        $this->categoryModel->update($id, [
            'parent_id' => $this->request->getPost('parent_id'),
            'nama'      => $nama,
            'slug'      => $slug
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Sub-kategori berhasil diperbarui.');
    }

    /**
     * Proses hapus sub-kategori
     */
    public function delete($id)
    {
        $category = $this->categoryModel->find($id);

        if (!$category) {
            return redirect()->to('/admin/categories')->with('error', 'Sub-kategori tidak ditemukan.');
        }

        $this->categoryModel->delete($id);

        return redirect()->to('/admin/categories')->with('success', 'Sub-kategori berhasil dihapus.');
    }
}