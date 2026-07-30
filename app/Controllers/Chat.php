<?php

namespace App\Controllers;

use App\Controllers\BaseController;

class Chat extends BaseController
{
    public function index()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $role = session()->get('role');

        // ================= ADMIN =================
        if ($role === 'admin') {
            return view('admin/chat', [
                'title'     => 'Chat User',
                'user_id'   => session()->get('user_id'),
                'username'  => session()->get('user_name'),
                'role'      => $role
            ]);
        }

        // ================= USER =================
        return view('chat/chats', [
            'title'     => 'Chat Admin',
            'user_id'   => session()->get('user_id'),
            'username'  => session()->get('user_name'),
            'role'      => $role,
            'avatar'    => session()->get('user_avatar')
        ]);
    }


    // ================= CHAT PEMBELI KE TOKO TERTENTU =================
    public function storeChat($storeId)
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login')->with('error', 'Silakan masuk terlebih dahulu untuk menghubungi penjual.');
        }

        // Ambil data toko tujuan berdasarkan ID
        $storeModel = new \App\Models\StoreModel();
        $store = $storeModel->find($storeId);

        if (!$store) {
            return redirect()->back()->with('error', 'Toko tidak ditemukan.');
        }

        return view('chat/store_room', [
            'title'    => 'Chat dengan ' . $store['nama_toko'],
            'store'    => $store,
            'user_id'  => session()->get('user_id'),
            'username' => session()->get('user_name'),
            'role'     => session()->get('role'),
        ]);
    }


    // ================= KOTAK MASUK CHAT TOKO (SISI PENJUAL) =================
    public function store()
    {
        if (!session()->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $role = session()->get('role');

        if ($role !== 'penjual') {
            return redirect()->to('/chat')->with('error', 'Akses khusus penjual.');
        }

        $storeModel = new \App\Models\StoreModel();
        $store = $storeModel->where('user_id', $userId)->first();

        if (!$store) {
            return redirect()->to('/confirm')->with('error', 'Anda harus mendaftarkan toko terlebih dahulu.');
        }

        // ✅ Diperbaiki mengarah langsung ke view 'store/inbox' yang sudah kita buat
        return view('store/inbox', [
            'title'    => 'Kotak Masuk Chat Toko',
            'store'    => $store,
            'user_id'  => $userId,
            'username' => session()->get('user_name'),
            'role'     => $role
        ]);
    }


    // ================= KOTAK MASUK CHAT MASUK (SISI PENJUAL) =================
    public function storeInbox()
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'penjual') {
            return redirect()->to('/login');
        }

        $userId = session()->get('user_id');
        $storeModel = new \App\Models\StoreModel();
        $store = $storeModel->where('user_id', $userId)->first();

        if (!$store) {
            return redirect()->to('/confirm')->with('error', 'Silakan daftarkan toko terlebih dahulu.');
        }

        return view('store/inbox', [
            'title'    => 'Kotak Masuk Chat Toko',
            'store'    => $store,
            'user_id'  => $userId,
            'username' => session()->get('user_name'),
            'role'     => session()->get('role'),
        ]);
    }


    // ================= RUANG BALAS CHAT PELANGGAN (SISI PENJUAL) =================
    public function storeChatRoom($roomId)
    {
        if (!session()->get('logged_in') || session()->get('role') !== 'penjual') {
            return redirect()->to('/login');
        }

        return view('store/chat_room', [
            'title'    => 'Balas Pesan Pelanggan',
            'room_id'  => $roomId,
            'user_id'  => session()->get('user_id'),
            'username' => session()->get('user_name'),
            'role'     => session()->get('role'),
        ]);
    }
}