<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-5xl mx-auto py-8 px-4">
    <!-- Header -->
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-800">Kotak Masuk Pesan Toko</h1>
            <p class="text-sm text-slate-500 mt-1">Daftar pelanggan yang menghubungi toko <strong><?= esc($store['nama_toko']) ?></strong></p>
        </div>
        <a href="<?= base_url('store') ?>" class="text-sm bg-slate-200 hover:bg-slate-300 text-slate-700 px-4 py-2 rounded-xl transition">
            ← Kembali ke Dashboard
        </a>
    </div>

    <!-- Container Daftar Chat (Di-load secara dinamis via Firebase) -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div id="chat-list" class="divide-y divide-slate-100">
            <div class="p-8 text-center text-slate-400 text-sm">Memuat daftar percakapan...</div>
        </div>
    </div>
</div>

<!-- 🔥 DATA STORE & USER -->
<script>
    const STORE_ID = "<?= $store['id'] ?>";
    const USER_ID = "<?= $user_id ?>";
</script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getFirestore, collection, query, where, onSnapshot } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    const firebaseConfig = {
        apiKey: "AIzaSyDB8tw1NjyI7IjGYD2mfAStz2HZMwqVCjI",
        authDomain: "ci4-chat.firebaseapp.com",
        projectId: "ci4-chat",
        storageBucket: "ci4-chat.firebasestorage.app",
        messagingSenderId: "29761040885",
        appId: "1:29761040885:web:d6e7108e40dba21db930bc"
    };

    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    const escapeHtml = (text) => {
        if (!text) return "";
        return text.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\"/g, "&quot;").replace(/'/g, "&#039;");
    };

    // Query berdasarkan store_id saja (Aman tanpa perlu menunggu indeks komposit Firebase)
    const q = query(
        collection(db, "store_chats"),
        where("store_id", "==", STORE_ID)
    );

    onSnapshot(q, (snapshot) => {
        const chatList = document.getElementById("chat-list");
        chatList.innerHTML = "";

        if (snapshot.empty) {
            chatList.innerHTML = `
                <div class="p-12 text-center">
                    <svg class="w-12 h-12 mx-auto mb-3 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M21 12c0 4.418-4.03 8-9 8a9.77 9.77 0 01-4-.8L3 20l1.8-3.6A7.94 7.94 0 013 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
                    </svg>
                    <p class="text-sm font-medium text-slate-600">Belum ada pelanggan yang mengirim pesan.</p>
                </div>
            `;
            return;
        }

        // Kumpulkan data ke dalam array lalu urutkan berdasarkan waktu terbaru (updated_at) secara mandiri via JS
        let chats = [];
        snapshot.forEach((docSnap) => {
            chats.push({ id: docSnap.id, ...docSnap.data() });
        });

        chats.sort((a, b) => {
            let timeA = a.updated_at ? (a.updated_at.toMillis ? a.updated_at.toMillis() : new Date(a.updated_at).getTime()) : 0;
            let timeB = b.updated_at ? (b.updated_at.toMillis ? b.updated_at.toMillis() : new Date(b.updated_at).getTime()) : 0;
            return timeB - timeA;
        });

        chats.forEach((data) => {
            const roomId = data.id;
            const customerName = data.customer_name || "Pelanggan";
            const lastMessage = data.last_message || "Mengirim pesan baru...";

            const item = document.createElement("a");
            item.href = `<?= base_url('store/chat/room/') ?>/${roomId}`;
            item.className = "flex items-center justify-between p-4 hover:bg-slate-50 transition block";
            item.innerHTML = `
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 rounded-full bg-green-100 text-green-700 font-bold flex items-center justify-center text-lg">
                        ${escapeHtml(customerName.charAt(0).toUpperCase())}
                    </div>
                    <div>
                        <h4 class="font-semibold text-slate-800 text-sm">${escapeHtml(customerName)}</h4>
                        <p class="text-xs text-slate-500 mt-0.5 line-clamp-1">${escapeHtml(lastMessage)}</p>
                    </div>
                </div>
                <span class="text-xs bg-green-50 text-green-600 font-medium px-3 py-1.5 rounded-xl border border-green-200">
                    Balas Pesan →
                </span>
            `;
            chatList.appendChild(item);
        });
    });
</script>

<?= $this->endSection() ?>