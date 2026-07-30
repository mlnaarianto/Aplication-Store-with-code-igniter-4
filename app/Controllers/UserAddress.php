<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserAddressModel;

class UserAddress extends BaseController
{
    protected $addressModel;

    public function __construct()
    {
        $this->addressModel = new UserAddressModel();
    }

    // Menampilkan daftar alamat pengguna
    public function index()
    {
        $userId = session()->get('user_id');

        return view('user/addresses/index', [
            'addresses' => $this->addressModel->where('user_id', $userId)->findAll()
        ]);
    }

    // Menyimpan alamat baru
    public function store()
    {
        $userId = session()->get('user_id');

        $rules = [
            'label_alamat'   => 'required|max_length[50]',
            'nama_penerima'  => 'required|max_length[150]',
            'telepon'        => 'required|max_length[20]',
            'alamat_lengkap' => 'required',
            'kota'           => 'required|max_length[100]',
            'provinsi'       => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        // Cek apakah ini alamat pertama, jika ya jadikan primary otomatis
        $existingCount = $this->addressModel->where('user_id', $userId)->countAllResults();
        $isPrimary = ($existingCount === 0) ? 1 : ($this->request->getPost('is_primary') ? 1 : 0);

        // Jika diset primary, nonaktifkan primary pada alamat lain
        if ($isPrimary) {
            $this->addressModel->where('user_id', $userId)->set(['is_primary' => 0])->update();
        }

        $this->addressModel->insert([
            'user_id'        => $userId,
            'label_alamat'   => $this->request->getPost('label_alamat'),
            'nama_penerima'  => $this->request->getPost('nama_penerima'),
            'telepon'        => $this->request->getPost('telepon'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'kota'           => $this->request->getPost('kota'),
            'provinsi'       => $this->request->getPost('provinsi'),
            'kode_pos'       => $this->request->getPost('kode_pos'),
            'is_primary'     => $isPrimary,
        ]);

        return redirect()->back()->with('success', 'Alamat berhasil ditambahkan.');
    }

    // 🔥 Mengambil data untuk form edit (biasanya dipakai jika menggunakan modal dinamis atau halaman terpisah)
    public function edit($id)
    {
        $userId = session()->get('user_id');
        $address = $this->addressModel->find($id);

        if (!$address || $address['user_id'] != $userId) {
            return redirect()->to('/address')->with('error', 'Alamat tidak ditemukan.');
        }

        return view('user/addresses/edit', [
            'address' => $address
        ]);
    }

    // 🔥 Memproses update data alamat
    public function update($id)
    {
        $userId = session()->get('user_id');
        $address = $this->addressModel->find($id);

        if (!$address || $address['user_id'] != $userId) {
            return redirect()->to('/address')->with('error', 'Alamat tidak ditemukan.');
        }

        $rules = [
            'label_alamat'   => 'required|max_length[50]',
            'nama_penerima'  => 'required|max_length[150]',
            'telepon'        => 'required|max_length[20]',
            'alamat_lengkap' => 'required',
            'kota'           => 'required|max_length[100]',
            'provinsi'       => 'required|max_length[100]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('error', implode('<br>', $this->validator->getErrors()));
        }

        $isPrimary = $this->request->getPost('is_primary') ? 1 : 0;

        // Jika di-set primary, nonaktifkan primary pada alamat lain milik user ini
        if ($isPrimary) {
            $this->addressModel->where('user_id', $userId)->set(['is_primary' => 0])->update();
        }

        $this->addressModel->update($id, [
            'label_alamat'   => $this->request->getPost('label_alamat'),
            'nama_penerima'  => $this->request->getPost('nama_penerima'),
            'telepon'        => $this->request->getPost('telepon'),
            'alamat_lengkap' => $this->request->getPost('alamat_lengkap'),
            'kota'           => $this->request->getPost('kota'),
            'provinsi'       => $this->request->getPost('provinsi'),
            'kode_pos'       => $this->request->getPost('kode_pos'),
            'is_primary'     => $isPrimary,
        ]);

        return redirect()->to('/address')->with('success', 'Alamat berhasil diperbarui.');
    }

    // Mengatur alamat utama
    public function setPrimary($id)
    {
        $userId = session()->get('user_id');
        $address = $this->addressModel->find($id);

        if (!$address || $address['user_id'] != $userId) {
            return redirect()->back()->with('error', 'Alamat tidak ditemukan.');
        }

        // Reset semua alamat user ini jadi non-primary
        $this->addressModel->where('user_id', $userId)->set(['is_primary' => 0])->update();

        // Set alamat pilihan jadi primary
        $this->addressModel->update($id, ['is_primary' => 1]);

        return redirect()->back()->with('success', 'Alamat utama berhasil diubah.');
    }

    // Menghapus alamat
    public function delete($id)
    {
        $userId = session()->get('user_id');
        $address = $this->addressModel->find($id);

        if (!$address || $address['user_id'] != $userId) {
            return redirect()->back()->with('error', 'Alamat tidak ditemukan.');
        }

        $this->addressModel->delete($id);

        return redirect()->back()->with('success', 'Alamat berhasil dihapus.');
    }
}