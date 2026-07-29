<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-7xl mx-auto py-6 px-4">

    <!-- Header -->
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Manajemen Kategori Utama</h1>
        <a href="<?= base_url('/admin/parents/create') ?>" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
            + Tambah Kategori
        </a>
    </div>

    <!-- Flash Messages -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4 border border-green-200">
            <?= session()->getFlashdata('success') ?>
        </div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
        <div class="bg-red-100 text-red-700 p-3 rounded-lg mb-4 border border-red-200">
            <?= session()->getFlashdata('error') ?>
        </div>
    <?php endif; ?>

    <!-- Table -->
    <div class="bg-white shadow rounded-xl overflow-hidden">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                <tr>
                    <th class="px-6 py-4 text-left">No</th>
                    <th class="px-6 py-4 text-left">Nama Kategori</th>
                    <th class="px-6 py-4 text-left">Slug</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200">
                <?php $no = 1; foreach ($parents as $parent): ?>
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-6 py-4 text-gray-600"><?= $no++ ?></td>
                        <td class="px-6 py-4 font-semibold text-gray-800">
                            <?= esc($parent['nama']) ?>
                        </td>
                        <td class="px-6 py-4 text-gray-500">
                            <?= esc($parent['slug']) ?>
                        </td>
                        <td class="px-6 py-4 text-center space-x-2">
                            <!-- Tombol Edit -->
                            <a href="<?= base_url('/admin/parents/edit/' . $parent['id']) ?>" 
                               class="bg-yellow-400 hover:bg-yellow-500 text-white px-3 py-1.5 rounded text-xs transition">
                                Edit
                            </a>

                            <!-- Tombol Hapus -->
                            <form action="<?= base_url('/admin/parents/delete/' . $parent['id']) ?>" method="post" class="inline" onsubmit="return confirm('Yakin ingin menghapus kategori ini?');">
                                <?= csrf_field() ?>
                                <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded text-xs transition">
                                    Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>

                <?php if (empty($parents)): ?>
                    <tr>
                        <td colspan="4" class="text-center py-8 text-gray-500">
                            Belum ada data Kategori Utama.
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

</div>

<?= $this->endSection() ?>