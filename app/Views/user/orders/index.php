<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto py-8 px-4">

    <div class="mb-6">
        <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
            <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path>
            </svg>
            Pesanan Saya
        </h2>
        <p class="text-slate-500 text-sm mt-1">Daftar riwayat transaksi dan status pembayaran pesanan Anda.</p>
    </div>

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

    <?php if (empty($orders)): ?>
        <!-- Jika Belum Ada Pesanan -->
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
            </svg>
            <h3 class="text-base font-semibold text-slate-700">Belum ada pesanan</h3>
            <p class="text-sm text-slate-500 mt-1 mb-6">Yuk, mulai berbelanja dan buat pesanan pertamamu!</p>
            <a href="<?= base_url('/') ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-md shadow-green-200">
                Mulai Belanja
            </a>
        </div>
    <?php else: ?>
        <div class="space-y-6">
            <?php foreach ($orders as $order): ?>
                <div class="bg-white rounded-2xl shadow overflow-hidden border border-slate-100">
                    
                    <!-- Header Kartu Pesanan (Toko, Invoice, & Status Pengiriman) -->
                    <div class="bg-slate-50 px-6 py-4 border-b flex flex-col sm:flex-row justify-between items-start sm:items-center gap-2">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                            <span class="font-bold text-slate-800 text-sm"><?= esc($order['nama_toko']) ?></span>
                            <span class="text-slate-300">•</span>
                            <span class="text-xs text-slate-500 font-mono"><?= esc($order['kode_invoice']) ?></span>
                        </div>

                        <div>
                            <?php 
                            $statusBadge = [
                                'pending'    => 'bg-amber-100 text-amber-700 border-amber-200',
                                'diproses'   => 'bg-blue-100 text-blue-700 border-blue-200',
                                'dikirim'    => 'bg-purple-100 text-purple-700 border-purple-200',
                                'selesai'    => 'bg-green-100 text-green-700 border-green-200',
                                'dibatalkan' => 'bg-red-100 text-red-700 border-red-200',
                            ][$order['status']] ?? 'bg-slate-100 text-slate-700 border-slate-200';
                            ?>
                            <span class="text-[10px] font-bold px-3 py-1 rounded-full border uppercase tracking-wider <?= $statusBadge ?>">
                                Status: <?= esc($order['status']) ?>
                            </span>
                        </div>
                    </div>

                    <!-- Daftar Item Produk dalam Pesanan -->
                    <div class="divide-y px-6">
                        <?php foreach ($order['items'] as $item): ?>
                            <div class="py-4 flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                                <div class="flex items-center gap-4">
                                    <img src="<?= !empty($item['gambar']) ? base_url('product/image/' . $item['gambar']) : 'https://via.placeholder.com/150?text=No+Image' ?>" 
                                         class="w-16 h-16 object-cover rounded-xl border bg-slate-50 flex-shrink-0" 
                                         alt="<?= esc($item['nama_produk']) ?>">
                                    <div>
                                        <h4 class="font-semibold text-slate-800 text-sm line-clamp-1"><?= esc($item['nama_produk']) ?></h4>
                                        <p class="text-xs text-slate-500 mt-0.5"><?= $item['quantity'] ?> barang x Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs text-slate-400 block">Total Produk</span>
                                    <span class="font-bold text-slate-800 text-sm">Rp <?= number_format($item['harga'] * $item['quantity'], 0, ',', '.') ?></span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>

                    <!-- Footer Kartu Pesanan (Info Pembayaran, Tombol Aksi, & Total Keseluruhan) -->
                    <div class="bg-slate-50 px-6 py-4 border-t flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                        <div class="text-xs text-slate-500 space-y-1">
                            <div>Tanggal: <span class="font-medium text-slate-700"><?= date('d M Y, H:i', strtotime($order['created_at'])) ?></span></div>
                            <div class="flex items-center gap-2">
                                <span>Pembayaran: <strong class="uppercase text-slate-700"><?= esc($order['metode_pembayaran']) ?></strong></span>
                                <?php 
                                $payBadge = [
                                    'pending' => 'bg-amber-50 text-amber-600 border-amber-200',
                                    'success' => 'bg-green-50 text-green-600 border-green-200',
                                    'unpaid'  => 'bg-red-50 text-red-600 border-red-200',
                                    'failed'  => 'bg-slate-100 text-slate-500 border-slate-200',
                                ][$order['status_pembayaran']] ?? 'bg-slate-50 text-slate-600 border-slate-200';
                                ?>
                                <span class="text-[9px] font-bold px-2 py-0.5 rounded border uppercase <?= $payBadge ?>">
                                    <?= esc($order['status_pembayaran']) ?>
                                </span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end flex-wrap">
                            
                            <!-- Tombol Bayar QRIS (Jika metode qris dan status bayar pending) -->
                            <?php if (strtolower($order['metode_pembayaran'] ?? '') === 'qris' && $order['status_pembayaran'] === 'pending'): ?>
                                <button type="button" 
                                        onclick="openQrisModal('<?= $order['id'] ?>', '<?= $order['kode_invoice'] ?>', '<?= number_format($order['total_harga'], 0, ',', '.') ?>', '<?= $order['total_harga'] ?>')" 
                                        class="text-xs bg-green-600 hover:bg-green-700 text-white font-medium px-3 py-2 rounded-xl transition shadow-sm flex items-center gap-1.5">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                                    </svg>
                                    Bayar QRIS
                                </button>
                            <?php endif; ?>

                            <!-- 🔥 Tombol Pesanan Selesai (Hanya muncul jika status sudah 'dikirim') -->
                            <?php if ($order['status'] === 'dikirim'): ?>
                                <form action="<?= base_url('orders/complete/' . $order['id']) ?>" method="post" onsubmit="return confirm('Pastikan barang sudah diterima dengan baik. Selesaikan pesanan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-xs bg-green-600 hover:bg-green-700 text-white font-medium px-3 py-2 rounded-xl transition shadow-sm flex items-center gap-1.5">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        Pesanan Diterima / Selesai ✅
                                    </button>
                                </form>
                            <?php endif; ?>

                            <!-- Tombol Batalkan Jika Masih Pending -->
                            <?php if ($order['status'] === 'pending'): ?>
                                <form action="<?= base_url('orders/cancel/' . $order['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-xs bg-red-50 hover:bg-red-100 text-red-600 font-medium px-3 py-2 rounded-xl border border-red-200 transition">
                                        Batalkan Pesanan
                                    </button>
                                </form>
                            <?php endif; ?>

                            <div class="text-right">
                                <span class="text-xs text-slate-600 font-medium block">Total Tagihan:</span>
                                <span class="text-base font-bold text-red-600">Rp <?= number_format($order['total_harga'], 0, ',', '.') ?></span>
                            </div>
                        </div>
                    </div>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<!-- ================= MODAL POPUP QRIS ================= -->
<div id="qrisModal" class="fixed inset-0 bg-black/60 z-50 hidden flex items-center justify-center p-4 backdrop-blur-sm">
    <div class="bg-white rounded-3xl max-w-sm w-full p-6 text-center space-y-4 relative shadow-2xl">
        
        <div>
            <span class="bg-green-100 text-green-700 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">QRIS Instant Payment</span>
            <h3 class="text-lg font-bold text-slate-800 mt-2">Scan QR Code</h3>
            <p class="text-xs text-slate-500 font-mono mt-0.5" id="modalInvoice"></p>
        </div>
        
        <div class="bg-slate-50 p-4 rounded-2xl border-2 border-dashed border-slate-200 inline-block">
            <img id="qrisImage" src="" alt="QRIS Barcode" class="w-52 h-52 mx-auto object-contain rounded-xl bg-white shadow-sm">
        </div>

        <div>
            <span class="text-xs text-slate-400 block">Jumlah Tagihan:</span>
            <span id="modalTotal" class="text-xl font-bold text-red-600"></span>
        </div>

        <div class="bg-amber-50 border border-amber-200 p-2.5 rounded-xl text-[11px] text-amber-800 text-left flex items-start gap-2">
            <svg class="w-4 h-4 text-amber-600 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <span>Scan pakai M-Banking / E-Wallet, atau klik tombol simulasi di bawah untuk mengetes pembayaran berhasil.</span>
        </div>

        <!-- Form Simulasi Bayar Berhasil -->
        <form id="formPayQris" action="" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-2xl transition text-sm shadow-md shadow-green-200 mb-2">
                Simulasi: Saya Sudah Bayar ✅
            </button>
        </form>

        <button type="button" onclick="closeQrisModal()" class="w-full bg-slate-100 hover:bg-slate-200 text-slate-700 font-semibold py-2.5 rounded-2xl transition text-xs">
            Tutup
        </button>
    </div>
</div>

<!-- ================= JAVASCRIPT MODAL & GENERATE QR ================= -->
<script>
function openQrisModal(orderId, invoice, formattedTotal, rawTotal) {
    document.getElementById('modalInvoice').innerText = invoice;
    document.getElementById('modalTotal').innerText = 'Rp ' + formattedTotal;
    
    // Set action URL pada form simulasi pembayaran secara dinamis
    document.getElementById('formPayQris').action = '<?= base_url('orders/pay-qris/') ?>' + orderId;
    
    // Generate QR Code dinamis
    const qrisDataText = `CI4STORE-PAY|INVOICE:${invoice}|TOTAL:${rawTotal}`;
    const qrApiUrl = `https://api.qrserver.com/v1/create-qr-code/?size=250x250&data=${encodeURIComponent(qrisDataText)}`;
    
    document.getElementById('qrisImage').src = qrApiUrl;
    document.getElementById('qrisModal').classList.remove('hidden');
}

function closeQrisModal() {
    document.getElementById('qrisModal').classList.add('hidden');
}
</script>

<?= $this->endSection() ?>