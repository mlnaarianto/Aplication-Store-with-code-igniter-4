<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col h-[650px]">
        
        <!-- Header Chat Toko -->
        <div class="bg-gradient-to-r from-green-600 to-slate-900 px-6 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-bold text-lg">
                    <?= strtoupper(substr($store['nama_toko'], 0, 1)) ?>
                </div>
                <div>
                    <h2 class="text-lg font-bold"><?= esc($store['nama_toko']) ?></h2>
                    <p class="text-xs text-slate-200">Toko Terverifikasi • Hubungi penjual untuk tanya produk</p>
                </div>
            </div>
            <a href="javascript:history.back()" class="text-xs bg-white/10 hover:bg-white/20 px-3 py-2 rounded-xl transition">
                Kembali
            </a>
        </div>

        <!-- Box Pesan -->
        <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50">
            <div class="text-center text-xs text-slate-400">Memuat obrolan dengan penjual...</div>
        </div>

        <!-- Input Pesan -->
        <div class="p-4 bg-white border-t border-slate-200 flex gap-3 items-center">
            <input id="message-input" type="text" placeholder="Tulis pesan untuk penjual..." class="flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-green-500 focus:outline-none" />
            <button onclick="sendStoreBuyerMessage()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-2xl text-sm transition shadow-sm">
                Kirim
            </button>
        </div>

    </div>
</div>

<!-- 🔥 SESSION & DATA TOKO -->
<script>
    const STORE_ID = "<?= $store['id'] ?>";
    const USER_ID = "<?= $user_id ?>";
    const USERNAME = "<?= $username ?>";
    const ROLE = "<?= $role ?>";

    // Unik Room ID untuk percakapan pembeli ini dengan toko tersebut
    const ROOM_ID = `store_${STORE_ID}_user_${USER_ID}`;
</script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getFirestore, collection, addDoc, query, orderBy, onSnapshot, serverTimestamp, doc, setDoc } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    const formatTime = (timestamp) => {
        if (!timestamp) return "";
        const date = timestamp.toDate ? timestamp.toDate() : new Date(timestamp);
        return new Intl.DateTimeFormat('id-ID', { hour: '2-digit', minute: '2-digit' }).format(date);
    };

    // Inisialisasi dokumen room di Firestore dengan data customer lengkap agar tercatat di panel penjual
    async function initRoom() {
        await setDoc(doc(db, "store_chats", ROOM_ID), {
            store_id: STORE_ID,
            customer_id: USER_ID,
            customer_name: USERNAME,
            updated_at: serverTimestamp()
        }, { merge: true });
    }

    // Realtime Listener Pesan
    const q = query(
        collection(db, "store_chats", ROOM_ID, "messages"),
        orderBy("created_at", "asc")
    );

    onSnapshot(q, (snapshot) => {
        const chatBox = document.getElementById("chat-box");
        chatBox.innerHTML = "";

        if (snapshot.empty) {
            chatBox.innerHTML = '<div class="text-center text-xs text-slate-400">Belum ada percakapan. Mulai tanyakan produk ke penjual!</div>';
            return;
        }

        snapshot.forEach((docSnap) => {
            const data = docSnap.data();
            const isMe = data.sender_id == USER_ID;
            const timeText = formatTime(data.created_at);

            const div = document.createElement("div");
            div.className = isMe ? "text-right" : "text-left";
            div.innerHTML = `
                <div class="inline-block max-w-[75%] rounded-2xl px-4 py-3 text-xs ${isMe ? 'bg-green-600 text-white' : 'bg-white text-slate-800 border border-slate-200'} shadow-sm">
                    <span class="block font-semibold text-[10px] opacity-75 mb-0.5">${isMe ? 'Kamu' : escapeHtml(data.sender_name)}</span>
                    <p class="whitespace-pre-wrap break-words">${escapeHtml(data.message)}</p>
                    ${timeText ? `<span class="block text-[9px] text-right mt-1 opacity-70">${timeText}</span>` : ''}
                </div>
            `;
            chatBox.appendChild(div);
        });

        chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: "smooth" });
    });

    // Kirim Pesan
    window.sendStoreBuyerMessage = async () => {
        const input = document.getElementById("message-input");
        const text = input.value.trim();
        if (!text) return;

        await initRoom();

        await addDoc(collection(db, "store_chats", ROOM_ID, "messages"), {
            message: text,
            sender_id: USER_ID,
            sender_name: USERNAME,
            sender_role: ROLE,
            created_at: serverTimestamp()
        });

        // Update last message beserta identitas customer agar tampil di inbox penjual
        await setDoc(doc(db, "store_chats", ROOM_ID), {
            store_id: STORE_ID,
            customer_id: USER_ID,
            customer_name: USERNAME,
            last_message: text,
            updated_at: serverTimestamp()
        }, { merge: true });

        input.value = "";
    };

    document.getElementById("message-input").addEventListener("keydown", (e) => {
        if (e.key === "Enter") sendStoreBuyerMessage();
    });

    initRoom();
</script>

<?= $this->endSection() ?>