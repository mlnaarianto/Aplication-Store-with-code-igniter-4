<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto py-8 px-4">
    
    <!-- Judul Kategori -->
    <div class="mb-8">
        <h1 class="text-2xl font-bold text-slate-800">Kategori: <?= esc($category['nama']) ?></h1>
        <p class="text-sm text-slate-500 mt-1">Menampilkan produk pilihan dalam kategori ini.</p>
    </div>

    <?php if (empty($products)): ?>
        <!-- Jika Produk Kosong -->
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
            </svg>
            <h3 class="text-lg font-semibold text-slate-700">Belum ada produk di kategori ini</h3>
            <p class="text-sm text-slate-500 mt-1 mb-6">Silakan cek kembali nanti atau cari produk lainnya.</p>
            <a href="<?= base_url('/') ?>" class="inline-block bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-2.5 rounded-xl transition shadow-md shadow-green-200">
                Kembali ke Beranda
            </a>
        </div>
    <?php else: ?>
        <!-- Grid Produk -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-5">
            <?php foreach ($products as $product): ?>
                <div class="bg-white rounded-2xl shadow hover:shadow-lg transition overflow-hidden group flex flex-col justify-between">
                    <div>
                        <div class="relative">
                            <img src="<?= !empty($product['gambar']) ? base_url('product/image/' . $product['gambar']) : 'https://via.placeholder.com/300?text=No+Image' ?>" 
                                 class="w-full h-48 object-contain bg-white p-4" 
                                 alt="<?= esc($product['nama_produk']) ?>">
                            
                            <?php if ($product['stok_total'] <= 0): ?>
                                <span class="absolute top-2 right-2 bg-red-500 text-white text-xs px-2 py-1 rounded-full">Habis</span>
                            <?php endif; ?>
                        </div>

                        <div class="p-4">
                            <span class="text-[10px] bg-green-50 text-green-700 px-2 py-0.5 rounded font-medium">
                                <?= esc($product['nama_toko'] ?? 'Toko') ?>
                            </span>

                            <h3 class="text-sm font-semibold line-clamp-2 mt-1.5 group-hover:text-green-600 transition">
                                <?= esc($product['nama_produk']) ?>
                            </h3>

                            <div class="mt-2">
                                <p class="text-red-600 font-bold text-sm">
                                    Rp <?= number_format($product['harga_min'], 0, ',', '.') ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi: Tambah ke Keranjang & Chat Pemilik Toko -->
                    <div class="p-4 pt-0">
                        <div class="flex items-center gap-2">
                            <!-- Tombol Keranjang -->
                            <?php if ($product['stok_total'] > 0): ?>
                                <form action="<?= base_url('cart/add') ?>" method="post" class="flex-1">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white text-xs font-medium py-2 rounded-lg transition flex items-center justify-center gap-1.5 shadow-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                        </svg>
                                        + Keranjang
                                    </button>
                                </form>
                            <?php else: ?>
                                <button disabled class="flex-1 bg-slate-200 text-slate-400 text-xs font-medium py-2 rounded-lg cursor-not-allowed text-center">
                                    Habis
                                </button>
                            <?php endif; ?>

                            <!-- 🔥 Tombol Chat Penjual (Hanya muncul jika user login sebagai pembeli dan data store_id ada) -->
                            <?php if (session()->get('logged_in') && session()->get('role') === 'pembeli' && !empty($product['store_id'])): ?>
                                <a href="<?= base_url('chat/store/' . $product['store_id']) ?>" 
                                   title="Chat Pemilik Toko"
                                   class="bg-indigo-50 hover:bg-indigo-100 text-indigo-600 p-2 rounded-lg transition border border-indigo-200 flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16h6M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.8L3 20l1.8-3.6A7.94 7.94 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                                    </svg>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<?= $this->endSection() ?>