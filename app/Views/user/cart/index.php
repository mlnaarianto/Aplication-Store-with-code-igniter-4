<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-6xl mx-auto py-8 px-4">

    <h2 class="text-2xl font-bold mb-6 flex items-center gap-2 text-slate-800">
        <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
        </svg>
        Keranjang Belanja Kamu
    </h2>

    <!-- Tampilkan Notifikasi Sukses/Error -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-xl mb-6 text-sm">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <?php if (empty($carts)): ?>
        <!-- ================= KERANJANG KOSONG ================= -->
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <svg class="w-20 h-20 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
            </svg>
            <h3 class="text-lg font-semibold text-slate-700">Keranjang belanja kamu masih kosong</h3>
            <p class="text-sm text-slate-500 mt-1 mb-6">Yuk, cari produk favoritmu dan mulai berbelanja!</p>
            <a href="<?= base_url('/') ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-md shadow-green-200">
                Mulai Belanja
            </a>
        </div>
    <?php else: ?>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

            <!-- ================= DAFTAR ITEM KERANJANG (KIRI) ================= -->
            <div class="lg:col-span-2 space-y-4">

                <?php
                // Kelompokkan item berdasarkan Toko (Store)
                $groupedCarts = [];
                foreach ($carts as $item) {
                    $groupedCarts[$item['store_id']]['nama_toko'] = $item['nama_toko'];
                    $groupedCarts[$item['store_id']]['items'][] = $item;
                }
                ?>

                <?php foreach ($groupedCarts as $storeId => $group): ?>
                    <div class="bg-white rounded-2xl shadow overflow-hidden">
                        <!-- Header Toko -->
                        <div class="bg-slate-50 px-6 py-3 border-b flex items-center gap-2">
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-bold text-slate-800 text-sm"><?= esc($group['nama_toko']) ?></span>
                        </div>

                        <!-- Daftar Produk dalam Toko -->
                        <div class="divide-y">
                            <?php foreach ($group['items'] as $item): ?>
                                <div class="p-5 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">

                                    <!-- Detail Produk -->
                                    <div class="flex items-center gap-4">
                                        <img src="<?= !empty($item['gambar']) ? base_url('product/image/' . $item['gambar']) : 'https://via.placeholder.com/150?text=No+Image' ?>"
                                             class="w-20 h-20 object-cover rounded-xl border bg-slate-50 flex-shrink-0"
                                             alt="<?= esc($item['nama_produk']) ?>">

                                        <div>
                                            <h4 class="font-semibold text-slate-800 text-sm line-clamp-2"><?= esc($item['nama_produk']) ?></h4>
                                            <p class="text-red-600 font-bold text-sm mt-1">
                                                Rp <?= number_format($item['harga_min'], 0, ',', '.') ?>
                                            </p>
                                            <span class="text-xs text-slate-400 block mt-0.5">Stok tersedia: <?= $item['stok_total'] ?></span>
                                        </div>
                                    </div>

                                    <!-- Kontrol Kuantitas & Hapus -->
                                    <div class="flex items-center justify-between w-full sm:w-auto gap-4 mt-2 sm:mt-0">
                                        <!-- Form Update Kuantitas -->
                                        <form action="<?= base_url('cart/update/' . $item['id']) ?>" method="post" class="flex items-center border rounded-lg overflow-hidden bg-slate-50">
                                            <?= csrf_field() ?>
                                            <input type="number" name="quantity" value="<?= $item['quantity'] ?>" min="1" max="<?= $item['stok_total'] ?>"
                                                class="w-16 py-1.5 text-center text-sm bg-transparent focus:outline-none font-medium"
                                                onchange="this.form.submit()">
                                        </form>

                                        <!-- Tombol Hapus -->
                                        <form action="<?= base_url('cart/delete/' . $item['id']) ?>" method="post" onsubmit="return confirm('Hapus produk ini dari keranjang?')">
                                            <?= csrf_field() ?>
                                            <button type="submit" class="text-slate-400 hover:text-red-600 transition p-2" title="Hapus item">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M10 3h4a1 1 0 011 1v2H9V4a1 1 0 011-1z"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>

                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

            </div>

            <!-- ================= RINGKASAN BELANJA (KANAN) ================= -->
            <div class="lg:col-span-1 space-y-4">

                <!-- Info Alamat Pengiriman -->
                <div class="bg-white rounded-2xl shadow p-5">
                    <div class="flex justify-between items-center mb-2">
                        <span class="font-bold text-slate-800 text-sm flex items-center gap-1.5">
                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            </svg>
                            Alamat Pengiriman
                        </span>
                        <a href="<?= base_url('address') ?>" class="text-xs text-green-600 font-medium hover:underline">
                            Ubah / Kelola
                        </a>
                    </div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pastikan alamat utama Anda sudah benar sebelum melanjutkan ke pembayaran pesanan.
                    </p>
                </div>

                <!-- Ringkasan Harga & Form Checkout -->
                <div class="bg-white rounded-2xl shadow p-6 sticky top-6">
                    <h3 class="font-bold text-lg text-slate-800 mb-4 pb-3 border-b">Ringkasan Belanja</h3>

                    <?php
                    $totalHarga = 0;
                    $totalItem = 0;
                    foreach ($carts as $item) {
                        $totalHarga += $item['harga_min'] * $item['quantity'];
                        $totalItem += $item['quantity'];
                    }
                    ?>

                    <div class="space-y-3 text-sm text-slate-600 mb-6">
                        <div class="flex justify-between">
                            <span>Total Item</span>
                            <span class="font-medium text-slate-800"><?= $totalItem ?> Barang</span>
                        </div>
                        <div class="flex justify-between text-base font-bold text-slate-800 pt-3 border-t">
                            <span>Total Harga</span>
                            <span class="text-red-600">Rp <?= number_format($totalHarga, 0, ',', '.') ?></span>
                        </div>
                    </div>

                    <!-- Form Checkout dengan Pilihan Metode Pembayaran -->
                    <form action="<?= base_url('orders/checkout') ?>" method="post" class="space-y-4">
                        <?= csrf_field() ?>

                        <!-- Pilihan Metode Pembayaran -->
                        <div class="space-y-2">
                            <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider">Metode Pembayaran</label>
                            
                            <div class="grid grid-cols-2 gap-3">
                                <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer hover:border-green-600 transition bg-slate-50/50">
                                    <input type="radio" name="metode_pembayaran" value="cod" checked class="text-green-600 focus:ring-green-500">
                                    <div>
                                        <span class="block text-xs font-semibold text-slate-800">COD</span>
                                        <span class="block text-[10px] text-slate-500">Bayar di tempat</span>
                                    </div>
                                </label>

                                <label class="flex items-center gap-3 p-3 border rounded-xl cursor-pointer hover:border-green-600 transition bg-slate-50/50">
                                    <input type="radio" name="metode_pembayaran" value="qris" class="text-green-600 focus:ring-green-500">
                                    <div>
                                        <span class="block text-xs font-semibold text-slate-800">QRIS</span>
                                        <span class="block text-[10px] text-slate-500">Scan & Bayar</span>
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Tombol Menuju Checkout Orders -->
                        <button type="submit"
                            class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-3 rounded-xl transition shadow-md shadow-green-200 text-center block">
                            Lanjut ke Pembayaran 🚀
                        </button>
                    </form>
                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

<?= $this->endSection() ?>