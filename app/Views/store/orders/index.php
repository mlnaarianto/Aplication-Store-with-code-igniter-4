<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto py-8 px-4">

    <div class="mb-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                </svg>
                Kelola Pesanan Masuk
            </h2>
            <p class="text-slate-500 text-sm mt-1">Daftar pesanan dari pembeli untuk toko <strong><?= esc($store['nama_toko']) ?></strong>.</p>
        </div>
        <a href="<?= base_url('store') ?>" class="text-xs bg-slate-100 hover:bg-slate-200 text-slate-700 font-medium px-4 py-2.5 rounded-xl transition">
            Kembali ke Dashboard Toko
        </a>
    </div>

    <!-- Notifikasi -->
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

    <?php if (empty($orders)): ?>
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="text-base font-semibold text-slate-700">Belum ada pesanan masuk</h3>
            <p class="text-sm text-slate-500 mt-1">Pesanan dari pembeli yang memilih toko kamu akan muncul di sini.</p>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($orders as$order): ?>
                <div class="bg-white rounded-2xl shadow overflow-hidden border border-slate-100">
                    
                    <!-- Header Kartu Pesanan -->
                    <div class="bg-slate-50 px-6 py-4 border-b flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                        <div class="flex items-center gap-2">
                            <span class="font-bold text-slate-800 text-sm">Invoice: <?= esc($order['kode_invoice']) ?></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs text-slate-500"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span>
                        </div>

                        <div>
                            <?php 
                            $statusBadge = [                                 'pending'    => 'bg-amber-100 text-amber-700 border-amber-200',                                 'diproses'   => 'bg-blue-100 text-blue-700 border-blue-200',                                 'dikirim'    => 'bg-purple-100 text-purple-700 border-purple-200',                                 'selesai'    => 'bg-green-100 text-green-700 border-green-200',                                 'dibatalkan' => 'bg-red-100 text-red-700 border-red-200',                             ][$order['status']] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                            ?>
                            <span class="text-[10px] font-bold px-3 py-1 rounded-full border uppercase tracking-wider <?= $statusBadge ?>">
                                Status: <?= esc($order['status']) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Info Pembeli & Alamat Pengiriman -->
                    <div class="px-6 py-4 bg-slate-50/50 border-b text-xs text-slate-600 grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="font-semibold text-slate-700 block mb-1">Informasi Pembeli:</span>
                            <p>Nama: <strong><?= esc($order['nama_pembeli']) ?></strong> (<?= esc($order['nama_penerima']) ?> - <?= esc($order['no_hp']) ?>)</p>
                            <p class="mt-0.5">Alamat: <?= esc($order['alamat_lengkap']) ?></p>
                        </div>
                        <div>
                            <span class="font-semibold text-slate-700 block mb-1">Status Pembayaran:</span>
                            <p>Metode: <strong class="uppercase"><?= esc($order['metode_pembayaran']) ?></strong></p>
                            <p class="mt-0.5">Keterangan: <span class="uppercase font-bold text-<?= $order['status_pembayaran'] === 'success' ? 'green' : 'amber' ?>-600"><?= esc($order['status_pembayaran']) ?></span></p>
                        </div>
                    </div>

                    <!-- Daftar Produk yang Dibeli -->
                    <div class="divide-y px-6">
                        <?php foreach ($order['items'] as$item): ?>
                            <div class="py-3 flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <img src="<?= !empty($item['gambar']) ? base_url('product/image/' . $item['gambar']) : 'https://via.placeholder.com/150?text=No+Image' ?>" 
                                         class="w-12 h-12 object-cover rounded-lg border bg-slate-50 flex-shrink-0" 
                                         alt="<?= esc($item['nama_produk']) ?>">
                                    <div>
                                        <h4 class="font-semibold text-slate-800 text-xs line-clamp-1"><?= esc($item['nama_produk']) ?></h4>
                                        <p class="text-[11px] text-slate-500"><?= $item['quantity'] ?> pcs x Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                                    </div>
                                </div>
                                <span class="font-bold text-slate-800 text-xs">Rp <?= number_format($item['harga'] *$item['quantity'], 0, ',', '.') ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Footer Kartu: Update Status oleh Penjual & Total -->
                    <div class="bg-slate-50 px-6 py-4 border-t flex flex-col sm:flex-row justify-between items-center gap-4">
                        
                        <!-- Form Ubah Status Pesanan & Tombol COD -->
                        <div class="flex items-center gap-2 flex-wrap w-full sm:w-auto">
                            <form action="<?= base_url('store/orders/update/' . $order['id']) ?>" method="post" class="flex items-center gap-2">
                                <?= csrf_field() ?>
                                <span class="text-xs font-semibold text-slate-600">Ubah Status:</span>
                                <select name="status" class="text-xs border rounded-xl px-3 py-2 bg-white focus:outline-none focus:border-green-600 font-medium">
                                    <option value="pending" <?= $order['status'] == 'pending' ? 'selected' : '' ?>>Pending</option>
                                    <option value="diproses" <?= $order['status'] == 'diproses' ? 'selected' : '' ?>>Diproses</option>
                                    <option value="dikirim" <?= $order['status'] == 'dikirim' ? 'selected' : '' ?>>Dikirim</option>
                                    <option value="selesai" <?= $order['status'] == 'selesai' ? 'selected' : '' ?>>Selesai</option>
                                    <option value="dibatalkan" <?= $order['status'] == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
                                </select>
                                <button type="submit" class="text-xs bg-slate-800 hover:bg-slate-900 text-white font-medium px-3 py-2 rounded-xl transition">
                                    Simpan
                                </button>
                            </form>

                            <!-- 🔥 Tombol Konfirmasi Bayar Kurir (COD) -->
                            <?php if (strtolower($order['metode_pembayaran'] ?? '') === 'cod' &&$order['status_pembayaran'] === 'unpaid'): ?>
                                <form action="<?= base_url('store/orders/pay-cod/' . $order['id']) ?>" method="post" onsubmit="return confirm('Konfirmasi bahwa uang pembayaran COD sudah diterima dari kurir?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-xs bg-amber-600 hover:bg-amber-700 text-white font-medium px-3 py-2 rounded-xl transition shadow-sm flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        💰 Konfirmasi Bayar Kurir
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>

                        <div class="text-right w-full sm:w-auto">
                            <span class="text-[11px] text-slate-400 block">Total Pendapatan Order:</span>
                            <span class="text-sm font-bold text-red-600">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>