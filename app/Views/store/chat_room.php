<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto py-8 px-4">
    <div class="bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden flex flex-col h-[650px]">
        
        <!-- Header Chat -->
        <div class="bg-gradient-to-r from-green-600 to-slate-900 px-6 py-4 text-white flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center font-bold text-lg" id="customer-initial">
                    ?
                </div>
                <div>
                    <h2 class="text-lg font-bold" id="customer-name-title">Memuat Pelanggan...</h2>
                    <p class="text-xs text-slate-200">Balas pesan dari pelanggan toko Anda</p>
                </div>
            </div>
            <a href="<?= base_url('store/chats') ?>" class="text-xs bg-white/10 hover:bg-white/20 px-3 py-2 rounded-xl transition">
                ← Kotak Masuk
            </a>
        </div>

        <!-- Box Pesan -->
        <div id="chat-box" class="flex-1 overflow-y-auto p-6 space-y-4 bg-slate-50">
            <div class="text-center text-xs text-slate-400">Memuat riwayat obrolan...</div>
        </div>

        <!-- Input Pesan -->
        <div class="p-4 bg-white border-t border-slate-200 flex gap-3 items-center">
            <input id="message-input" type="text" placeholder="Tulis balasan untuk pelanggan..." class="flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-sm focus:border-green-500 focus:outline-none" />
            <button onclick="sendStoreSellerMessage()" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-3 rounded-2xl text-sm transition shadow-sm">
                Kirim
            </button>
        </div>

    </div>
</div>

<!-- 🔥 SESSION & ROOM ID -->
<script>
    const ROOM_ID = "<?= $room_id ?>";
    const USER_ID = "<?= $user_id ?>";
    const USERNAME = "<?= $username ?>";
    const ROLE = "<?= $role ?>";
</script>

<script type="module">
    import { initializeApp } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import { getFirestore, collection, addDoc, query, orderBy, onSnapshot, serverTimestamp, doc, getDoc, setDoc } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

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

    // Ambil info nama pelanggan dari dokumen room firestore
    async function loadRoomInfo() {
        const roomDoc = await getDoc(doc(db, "store_chats", ROOM_ID));
        if (roomDoc.exists()) {
            const data = roomDoc.data();
            const custName = data.customer_name || "Pelanggan";
            document.getElementById("customer-name-title").innerText = custName;
            document.getElementById("customer-initial").innerText = custName.charAt(0).toUpperCase();
        }
    }
    loadRoomInfo();

    // Realtime Listener Pesan
    const q = query(
        collection(db, "store_chats", ROOM_ID, "messages"),
        orderBy("created_at", "asc")
    );

    onSnapshot(q, (snapshot) => {
        const chatBox = document.getElementById("chat-box");
        chatBox.innerHTML = "";

        if (snapshot.empty) {
            chatBox.innerHTML = '<div class="text-center text-xs text-slate-400">Belum ada percakapan di ruang ini.</div>';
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
                    <span class="block font-semibold text-[10px] opacity-75 mb-0.5">${isMe ? 'Kamu (Penjual)' : escapeHtml(data.sender_name)}</span>
                    <p class="whitespace-pre-wrap break-words">${escapeHtml(data.message)}</p>
                    ${timeText ? `<span class="block text-[9px] text-right mt-1 opacity-70">${timeText}</span>` : ''}
                </div>
            `;
            chatBox.appendChild(div);
        });

        chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: "smooth" });
    });

    // Kirim Balasan Pesan dari Penjual
    window.sendStoreSellerMessage = async () => {
        const input = document.getElementById("message-input");
        const text = input.value.trim();
        if (!text) return;

        await addDoc(collection(db, "store_chats", ROOM_ID, "messages"), {
            message: text,
            sender_id: USER_ID,
            sender_name: USERNAME,
            sender_role: ROLE,
            created_at: serverTimestamp()
        });

        await setDoc(doc(db, "store_chats", ROOM_ID), {
            last_message: text,
            updated_at: serverTimestamp()
        }, { merge: true });

        input.value = "";
    };

    document.getElementById("message-input").addEventListener("keydown", (e) => {
        if (e.key === "Enter") sendStoreSellerMessage();
    });
</script>

<?= $this->endSection() ?>