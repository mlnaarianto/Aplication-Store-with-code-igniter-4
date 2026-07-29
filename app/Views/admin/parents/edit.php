<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-2xl mx-auto py-6 px-4">
    <div class="bg-white p-6 rounded-xl shadow border border-gray-100">
        <h1 class="text-2xl font-bold mb-6 text-gray-800">Edit Kategori Utama</h1>

        <!-- Error Validation -->
        <?php if (session()->getFlashdata('error')): ?>
            <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-6 text-sm border border-red-200">
                <?= session()->getFlashdata('error') ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('/admin/parents/update/' . $parent['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Kategori</label>
                <input type="text" name="nama" value="<?= old('nama', $parent['nama']) ?>" required
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-200 focus:border-blue-600 outline-none transition"
                    placeholder="Contoh: Elektronik, Pakaian, Makanan...">
                <p class="text-xs text-gray-500 mt-2">*Mengubah nama akan otomatis memperbarui slug kategori ini.</p>
            </div>

            <div class="flex justify-end space-x-3 mt-8">
                <a href="<?= base_url('/admin/parents') ?>" class="px-5 py-2 text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition font-medium">
                    Batal
                </a>
                <button type="submit" class="px-5 py-2 text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition font-medium">
                    Update Data
                </button>
            </div>
        </form>
    </div>
</div>

<?= $this->endSection() ?>