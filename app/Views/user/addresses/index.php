<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto py-8 px-4">

    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-6">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 flex items-center gap-2">
                <svg class="w-7 h-7 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                </svg>
                Alamat Pengiriman
            </h2>
            <p class="text-slate-500 text-sm mt-1">Kelola alamat pengiriman untuk kemudahan belanja Anda.</p>
        </div>

        <!-- Tombol Buka Modal Tambah Alamat -->
        <button onclick="toggleModal('addAddressModal', true)" 
                class="bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-5 py-2.5 rounded-xl transition shadow-md shadow-green-200 inline-flex items-center gap-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg>
            Tambah Alamat Baru
        </button>
    </div>

    <!-- Notifikasi Sukses / Error -->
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

    <!-- Daftar Alamat -->
    <?php if (empty($addresses)): ?>
        <div class="bg-white rounded-2xl shadow p-12 text-center">
            <svg class="w-16 h-16 mx-auto mb-4 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
            </svg>
            <h3 class="text-base font-semibold text-slate-700">Belum ada alamat tersimpan</h3>
            <p class="text-sm text-slate-500 mt-1">Tambahkan alamat pengiriman agar Anda bisa melanjutkan pesanan.</p>
        </div>
    <?php else: ?>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <?php foreach ($addresses as $addr): ?>
                <div class="bg-white rounded-2xl shadow p-6 relative flex flex-col justify-between border-2 <?= $addr['is_primary'] ? 'border-green-500 bg-green-50/20' : 'border-transparent' ?>">
                    
                    <div>
                        <div class="flex justify-between items-start gap-2 mb-3">
                            <div class="flex items-center gap-2">
                                <span class="font-bold text-slate-800 text-base"><?= esc($addr['label_alamat']) ?></span>
                                <?php if ($addr['is_primary']): ?>
                                    <span class="bg-green-100 text-green-700 text-[10px] font-bold px-2.5 py-0.5 rounded-full border border-green-200">
                                        Utama
                                    </span>
                                <?php endif; ?>
                            </div>

                            <div class="flex items-center gap-2">
                                <!-- Tombol Edit Alamat -->
                                <button type="button" 
                                        onclick="openEditModal(<?= htmlspecialchars(json_encode($addr), ENT_QUOTES, 'UTF-8') ?>)"
                                        class="text-slate-400 hover:text-blue-600 transition p-1" title="Edit Alamat">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </button>

                                <!-- Tombol Hapus Alamat -->
                                <form action="<?= base_url('address/delete/' . $addr['id']) ?>" method="post" onsubmit="return confirm('Yakin ingin menghapus alamat ini?')">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="text-slate-400 hover:text-red-600 transition p-1" title="Hapus Alamat">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M10 3h4a1 1 0 011 1v2H9V4a1 1 0 011-1z"></path>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="text-sm text-slate-600 space-y-1">
                            <p class="font-semibold text-slate-800"><?= esc($addr['nama_penerima']) ?> <span class="text-slate-400 font-normal">(<?= esc($addr['telepon']) ?>)</span></p>
                            <p class="leading-relaxed"><?= esc($addr['alamat_lengkap']) ?></p>
                            <p><?= esc($addr['kota']) ?>, <?= esc($addr['provinsi']) ?> <?= esc($addr['kode_pos']) ?></p>
                        </div>
                    </div>

                    <!-- Tombol Atur Jadi Utama -->
                    <?php if (!$addr['is_primary']): ?>
                        <div class="mt-5 pt-3 border-t flex justify-end">
                            <form action="<?= base_url('address/primary/' . $addr['id']) ?>" method="post">
                                <?= csrf_field() ?>
                                <button type="submit" class="text-xs text-green-600 hover:text-green-700 font-medium hover:underline">
                                    Jadikan Alamat Utama
                                </button>
                            </form>
                        </div>
                    <?php endif; ?>

                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

</div>

<!-- ================= MODAL TAMBAH ALAMAT ================= -->
<div id="addAddressModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden animate-fade-in">
        
        <div class="px-6 py-4 border-b flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800 text-lg">Tambah Alamat Baru</h3>
            <button onclick="toggleModal('addAddressModal', false)" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form action="<?= base_url('address/store') ?>" method="post" class="p-6 space-y-4 text-sm">
            <?= csrf_field() ?>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Label Alamat (Contoh: Rumah, Kantor, Kos)</label>
                <input type="text" name="label_alamat" required placeholder="Rumah Utama" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nama Penerima</label>
                    <input type="text" name="nama_penerima" required placeholder="Nama lengkap" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nomor Telepon / WhatsApp</label>
                    <input type="text" name="telepon" required placeholder="08xxxxxxxxxx" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="alamat_lengkap" rows="3" required placeholder="Nama jalan, nomor rumah, RT/RW, patokan..." class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kota / Kabupaten</label>
                    <input type="text" name="kota" required placeholder="Batam" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" required placeholder="Kepulauan Riau" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kode Pos (Opsional)</label>
                    <input type="text" name="kode_pos" placeholder="29433" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-green-500">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_primary" value="1" id="add_is_primary" class="w-4 h-4 text-green-600 rounded border-slate-300 focus:ring-green-500">
                <label for="add_is_primary" class="text-slate-700 select-none">Jadikan sebagai alamat utama</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="toggleModal('addAddressModal', false)" class="px-5 py-2.5 border rounded-xl text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-green-600 hover:bg-green-700 text-white font-medium rounded-xl transition shadow-md shadow-green-200">
                    Simpan Alamat
                </button>
            </div>
        </form>

    </div>
</div>

<!-- ================= MODAL EDIT ALAMAT ================= -->
<div id="editAddressModal" class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-50 flex items-center justify-center p-4 hidden">
    <div class="bg-white rounded-2xl shadow-xl max-w-lg w-full overflow-hidden animate-fade-in">
        
        <div class="px-6 py-4 border-b flex justify-between items-center bg-slate-50">
            <h3 class="font-bold text-slate-800 text-lg">Edit Alamat</h3>
            <button onclick="toggleModal('editAddressModal', false)" class="text-slate-400 hover:text-slate-600">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <form id="editAddressForm" method="post" class="p-6 space-y-4 text-sm">
            <?= csrf_field() ?>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Label Alamat</label>
                <input type="text" name="label_alamat" id="edit_label_alamat" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nama Penerima</label>
                    <input type="text" name="nama_penerima" id="edit_nama_penerima" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Nomor Telepon</label>
                    <input type="text" name="telepon" id="edit_telepon" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <label class="block font-medium text-slate-700 mb-1">Alamat Lengkap</label>
                <textarea name="alamat_lengkap" id="edit_alamat_lengkap" rows="3" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500"></textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kota / Kabupaten</label>
                    <input type="text" name="kota" id="edit_kota" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Provinsi</label>
                    <input type="text" name="provinsi" id="edit_provinsi" required class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block font-medium text-slate-700 mb-1">Kode Pos (Opsional)</label>
                    <input type="text" name="kode_pos" id="edit_kode_pos" class="w-full border rounded-xl px-4 py-2.5 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <input type="checkbox" name="is_primary" value="1" id="edit_is_primary" class="w-4 h-4 text-blue-600 rounded border-slate-300 focus:ring-blue-500">
                <label for="edit_is_primary" class="text-slate-700 select-none">Jadikan sebagai alamat utama</label>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <button type="button" onclick="toggleModal('editAddressModal', false)" class="px-5 py-2.5 border rounded-xl text-slate-600 hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-xl transition shadow-md shadow-blue-200">
                    Simpan Perubahan
                </button>
            </div>
        </form>

    </div>
</div>

<!-- JavaScript Modal Handler -->
<script>
    function toggleModal(modalId, show) {
        const modal = document.getElementById(modalId);
        if (show) {
            modal.classList.remove('hidden');
        } else {
            modal.classList.add('hidden');
        }
    }

    // Fungsi untuk membuka modal edit dan mengisi form dengan data alamat
    function openEditModal(addressData) {
        // Set action form URL
        const form = document.getElementById('editAddressForm');
        form.action = '<?= base_url('address/update/') ?>' + addressData.id;

        // Isi field input dengan data alamat
        document.getElementById('edit_label_alamat').value = addressData.label_alamat;
        document.getElementById('edit_nama_penerima').value = addressData.nama_penerima;
        document.getElementById('edit_telepon').value = addressData.telepon;
        document.getElementById('edit_alamat_lengkap').value = addressData.alamat_lengkap;
        document.getElementById('edit_kota').value = addressData.kota;
        document.getElementById('edit_provinsi').value = addressData.provinsi;
        document.getElementById('edit_kode_pos').value = addressData.kode_pos || '';
        
        // Ceklist jika alamat utama
        document.getElementById('edit_is_primary').checked = (addressData.is_primary == 1);

        // Tampilkan modal
        toggleModal('editAddressModal', true);
    }
</script>

<style>
    @keyframes fadeIn {
        from { opacity: 0; transform: scale(0.95); }
        to { opacity: 1; transform: scale(1); }
    }
    .animate-fade-in {
        animation: fadeIn 0.2s ease-out forwards;
    }
</style>

<?= $this->endSection() ?>