<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-3xl mx-auto mt-10 bg-white p-6 rounded-2xl shadow mb-10">

    <h2 class="text-xl font-bold mb-6">Edit Produk</h2>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6 text-sm">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('product/update/' . $product['id']) ?>" method="post" enctype="multipart/form-data" class="space-y-5">
        <?= csrf_field() ?>

        <!-- Nama Produk -->
        <div>
            <label class="text-sm font-medium">Nama Produk</label>
            <input type="text" name="nama_produk" value="<?= old('nama_produk', $product['nama_produk']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none" required>
        </div>

        <!-- Kategori -->
        <div>
            <label class="text-sm font-medium">Kategori Produk</label>
            <select name="category_id" class="w-full mt-1 border rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-green-500 focus:outline-none" required>
                <option value="">-- Pilih Kategori --</option>
                <?php if (!empty($parents)): ?>
                    <?php foreach ($parents as $parent): ?>
                        <optgroup label="<?= esc($parent['nama']) ?>">
                            <?php 
                                $subCategories = array_filter($categories, function($cat) use ($parent) {
                                    return $cat['parent_id'] == $parent['id'];
                                });
                            ?>
                            <?php if (!empty($subCategories)): ?>
                                <?php foreach ($subCategories as $sub): ?>
                                    <option value="<?= $sub['id'] ?>" <?= old('category_id', $product['category_id']) == $sub['id'] ? 'selected' : '' ?>>
                                        <?= esc($sub['nama']) ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <option value="" disabled>-- Belum ada sub-kategori --</option>
                            <?php endif; ?>
                        </optgroup>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <!-- Gambar Produk -->
        <div>
            <label class="text-sm font-medium block mb-2">Foto Produk</label>
            <?php if (!empty($product['gambar'])): ?>
                <div class="mb-3">
                    <img src="<?= base_url('product/image/' . $product['gambar']) ?>" alt="Foto Produk" class="w-24 h-24 object-cover rounded-lg border shadow-sm">
                </div>
            <?php endif; ?>
            <input type="file" name="gambar" accept="image/*" class="w-full border rounded-lg px-3 py-2 text-sm bg-white file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
            <span class="text-xs text-slate-400 mt-1 block">Biarkan kosong jika tidak ingin mengubah foto.</span>
        </div>

        <!-- Deskripsi -->
        <div>
            <label class="text-sm font-medium">Deskripsi</label>
            <textarea name="deskripsi" rows="4" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none"><?= old('deskripsi', $product['deskripsi']) ?></textarea>
        </div>

        <!-- Harga -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Harga Min</label>
                <input type="number" name="harga_min" value="<?= old('harga_min', $product['harga_min']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none" required>
            </div>
            <div>
                <label class="text-sm font-medium">Harga Max</label>
                <input type="number" name="harga_max" value="<?= old('harga_max', $product['harga_max']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none" required>
            </div>
        </div>

        <!-- Stok & Berat -->
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="text-sm font-medium">Stok Total</label>
                <input type="number" name="stok_total" value="<?= old('stok_total', $product['stok_total']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none" required>
            </div>
            <div>
                <label class="text-sm font-medium">Berat (gram)</label>
                <input type="number" name="berat" value="<?= old('berat', $product['berat']) ?>" class="w-full mt-1 border rounded-lg px-3 py-2 focus:ring-2 focus:ring-green-500 focus:outline-none">
            </div>
        </div>

        <!-- Kondisi -->
        <div>
            <label class="text-sm font-medium">Kondisi</label>
            <select name="kondisi" class="w-full mt-1 border rounded-lg px-3 py-2 bg-white focus:ring-2 focus:ring-green-500 focus:outline-none">
                <option value="baru" <?= (old('kondisi', $product['kondisi']) == 'baru') ? 'selected' : '' ?>>Baru</option>
                <option value="bekas" <?= (old('kondisi', $product['kondisi']) == 'bekas') ? 'selected' : '' ?>>Bekas</option>
            </select>
        </div>

        <!-- Button -->
        <div class="flex justify-end gap-3 pt-4">
            <a href="<?= base_url('store') ?>" class="px-4 py-2 bg-slate-200 text-slate-700 rounded-lg hover:bg-slate-300 transition">Batal</a>
            <button type="submit" class="px-5 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                Update
            </button>
        </div>

    </form>
</div>

<?= $this->endSection() ?>