<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\ParentModel;

class Parents extends BaseController
{
    protected $parentModel;

    public function __construct()
    {
        $this->parentModel = new ParentModel();
    }

    /**
     * Tampilkan daftar kategori utama
     */
    public function index()
    {
        $parents = $this->parentModel->orderBy('created_at', 'DESC')->findAll();

        return view('admin/parents/index', [
            'parents' => $parents
        ]);
    }

    /**
     * Form tambah kategori utama
     */
    public function create()
    {
        return view('admin/parents/create');
    }

    /**
     * Proses simpan kategori utama
     */
    public function store()
    {
        $rules = [
            'nama' => [
                'rules'  => 'required|min_length[3]|is_unique[parents.nama]',
                'errors' => [
                    'required'   => 'Nama kategori utama wajib diisi.',
                    'min_length' => 'Nama kategori utama minimal 3 karakter.',
                    'is_unique'  => 'Nama kategori utama sudah digunakan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $nama = $this->request->getPost('nama');
        // Generate slug otomatis dari nama (misal: "Elektronik" -> "elektronik")
        $slug = url_title($nama, '-', true);
        
        $this->parentModel->insert([
            'nama' => $nama,
            'slug' => $slug
        ]);

        return redirect()->to('/admin/parents')->with('success', 'Kategori utama berhasil ditambahkan.');
    }

    /**
     * Form edit kategori utama
     */
    public function edit($id)
    {
        $parent = $this->parentModel->find($id);

        if (!$parent) {
            return redirect()->to('/admin/parents')->with('error', 'Kategori utama tidak ditemukan.');
        }

        return view('admin/parents/edit', [
            'parent' => $parent
        ]);
    }

    /**
     * Proses update kategori utama
     */
    public function update($id)
    {
        $parent = $this->parentModel->find($id);

        if (!$parent) {
            return redirect()->to('/admin/parents')->with('error', 'Kategori utama tidak ditemukan.');
        }

        // Validasi, pastikan nama boleh sama jika id-nya adalah id kategori ini sendiri
        $rules = [
            'nama' => [
                'rules'  => "required|min_length[3]|is_unique[parents.nama,id,{$id}]",
                'errors' => [
                    'required'   => 'Nama kategori utama wajib diisi.',
                    'min_length' => 'Nama kategori utama minimal 3 karakter.',
                    'is_unique'  => 'Nama kategori utama sudah digunakan.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()
                             ->withInput()
                             ->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $nama = $this->request->getPost('nama');
        // Update slug jika nama berubah
        $slug = url_title($nama, '-', true);
        
        $this->parentModel->update($id, [
            'nama' => $nama,
            'slug' => $slug
        ]);

        return redirect()->to('/admin/parents')->with('success', 'Kategori utama berhasil diperbarui.');
    }

    /**
     * Proses hapus kategori utama
     */
    public function delete($id)
    {
        $parent = $this->parentModel->find($id);

        if (!$parent) {
            return redirect()->to('/admin/parents')->with('error', 'Kategori utama tidak ditemukan.');
        }

        // Catatan: Jika nantinya tabel 'categories' (sub-kategori) sudah memiliki foreign key 'parent_id'
        // yang mengarah ke tabel 'parents' ini dengan mode RESTRICT, 
        // proses delete otomatis akan gagal dari level database jika parent ini masih punya sub-kategori.

        $this->parentModel->delete($id);

        return redirect()->to('/admin/parents')->with('success', 'Kategori utama berhasil dihapus.');
    }
}