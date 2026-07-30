<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="container mx-auto px-4 py-8">

    <h2 class="text-2xl font-bold mb-2">
        Selamat datang di CI4-Toko
    </h2>

    <?php if (!empty($keyword)): ?>
        <p class="mb-6 text-slate-500">
            Hasil pencarian untuk kata kunci: <b class="text-slate-800"><?= esc($keyword) ?></b>
            <a href="<?= base_url('/') ?>" class="text-xs text-green-600 hover:underline ml-2">(Reset Pencarian)</a>
        </p>
    <?php else: ?>
        <p class="mb-6 text-slate-500">Temukan berbagai produk menarik dari toko pilihan kami.</p>
    <?php endif; ?>

    <!-- Memuat komponen grid produk -->
    <?= $this->include('components/dashboard-cards') ?>

</div>

<?= $this->endSection() ?>