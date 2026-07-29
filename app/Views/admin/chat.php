<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="grid gap-6 xl:grid-cols-[320px_1fr]">

    <section class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-slate-50">
            <div class="flex items-center justify-between gap-3">
                <div>
                    <h2 class="text-xl font-semibold text-slate-900">Daftar Chat</h2>
                    <p class="text-sm text-slate-500">Pilih pengguna untuk melihat obrolan terbaru.</p>
                </div>
                <span class="inline-flex items-center rounded-full bg-emerald-500 px-3 py-1 text-xs font-semibold text-white">Live</span>
            </div>
        </div>

        <div class="p-4">
            <input id="search-user" type="text" placeholder="Cari user atau pesan..." class="w-full rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none" />
        </div>

        <div id="user-list" class="max-h-[640px] overflow-y-auto bg-white"></div>
    </section>

    <section class="rounded-3xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-200 bg-gradient-to-r from-indigo-600 to-slate-900 text-white">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <h2 id="current-chat-title" class="text-2xl font-semibold">Pilih pengguna untuk memulai chat</h2>
                    <p id="current-chat-subtitle" class="mt-1 text-sm text-slate-200">Daftar pengguna ada di panel sebelah kiri.</p>
                </div>
                <div class="rounded-2xl bg-white/15 px-4 py-2 text-sm">Admin Aktif</div>
            </div>
        </div>

        <div id="chat-box" class="min-h-[520px] max-h-[520px] overflow-y-auto bg-slate-50 p-6"></div>

        <div class="px-6 py-5 bg-white border-t border-slate-200">
            <div class="flex flex-col sm:flex-row gap-3">
                <input id="message" type="text" placeholder="Ketik pesan untuk pengguna..." class="flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none" />
                <button onclick="sendMessage()" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-base font-semibold text-white transition hover:bg-indigo-700">Kirim</button>
            </div>
            <p class="mt-3 text-sm text-slate-500">Pesan akan langsung terkirim setelah dikirim.</p>
        </div>
    </section>

</div>

<!-- 🔥 SESSION -->
<script>
    const USER_ID = "<?= $user_id ?>";
    const USERNAME = "<?= $username ?>";
    const ROLE = "<?= $role ?>";
</script>

<script type="module">
    import {
        initializeApp
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-app.js";
    import {
        getFirestore,
        collection,
        addDoc,
        query,
        orderBy,
        onSnapshot,
        serverTimestamp,
        doc,
        setDoc
    } from "https://www.gstatic.com/firebasejs/10.7.1/firebase-firestore.js";

    // ================= CONFIG =================
    const firebaseConfig = {
        apiKey: "AIzaSyDB8tw1NjyI7IjGYD2mfAStz2HZMwqVCjI",
        authDomain: "ci4-chat.firebaseapp.com",
        projectId: "ci4-chat",
        storageBucket: "ci4-chat.firebasestorage.app",
        messagingSenderId: "29761040885",
        appId: "1:29761040885:web:d6e7108e40dba21db930bc"
    };

    // ================= INIT =================
    const app = initializeApp(firebaseConfig);
    const db = getFirestore(app);

    let CURRENT_ROOM = null;
    let unsubscribe = null;
    let users = [];

    const escapeHtml = (text) => {
        if (!text) return "";
        return text.toString().replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/\"/g, "&quot;").replace(/'/g, "&#039;");
    };

    const formatTime = (timestamp) => {
        if (!timestamp) return "";
        const date = timestamp.toDate ? timestamp.toDate() : new Date(timestamp);
        return new Intl.DateTimeFormat('id-ID', {
            hour: '2-digit',
            minute: '2-digit'
        }).format(date);
    };

    const renderUserList = (filter = '') => {
        const userList = document.getElementById('user-list');
        const search = filter.trim().toLowerCase();
        userList.innerHTML = '';

        const visibleUsers = users.filter((user) => {
            if (!search) return true;
            const name = (user.name ?? 'User').toLowerCase();
            const message = (user.last_message ?? '').toLowerCase();
            return name.includes(search) || message.includes(search);
        });

        if (!visibleUsers.length) {
            userList.innerHTML = '<div class="p-5 text-sm text-slate-500">Tidak ada user ditemukan.</div>';
            return;
        }

        visibleUsers.forEach((user) => {
            const item = document.createElement('button');
            item.type = 'button';
            item.className = 'w-full text-left p-4 border-b border-slate-200 hover:bg-slate-50 transition';
            item.innerHTML = `
                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="font-semibold text-slate-900">${escapeHtml(user.name ?? 'User')}</p>
                        <p class="mt-1 text-sm text-slate-500 truncate">${escapeHtml(user.last_message ?? 'Belum ada pesan')}</p>
                    </div>
                    <span class="text-xs text-slate-400">${user.updated_at ? formatTime(user.updated_at) : ''}</span>
                </div>
            `;
            item.addEventListener('click', () => loadChat(user.id, user.name));
            userList.appendChild(item);
        });
    };

    const loadUsers = () => {
        const q = query(
            collection(db, 'chats'),
            orderBy('updated_at', 'desc')
        );

        onSnapshot(q, (snapshot) => {
            users = [];
            snapshot.forEach((docSnap) => {
                users.push({
                    id: docSnap.id,
                    ...docSnap.data()
                });
            });
            renderUserList(document.getElementById('search-user').value || '');
        });
    };

    const loadChat = (roomId, name) => {
        CURRENT_ROOM = roomId;
        document.getElementById('current-chat-title').textContent = name ? `Obrolan dengan ${name}` : 'Obrolan aktif';
        document.getElementById('current-chat-subtitle').textContent = name ? 'Kirim pesan untuk memulai atau melanjutkan percakapan.' : 'Pilih pengguna untuk melihat pesan.';

        const chatBox = document.getElementById('chat-box');
        chatBox.innerHTML = '<div class="text-center text-slate-500">Memuat obrolan...</div>';

        if (unsubscribe) unsubscribe();

        const q = query(
            collection(db, 'chats', roomId, 'messages'),
            orderBy('created_at')
        );

        unsubscribe = onSnapshot(q, (snapshot) => {
            chatBox.innerHTML = '';
            if (snapshot.empty) {
                chatBox.innerHTML = '<div class="text-center text-slate-500">Belum ada pesan di obrolan ini. Ketik pesan di bawah untuk memulai.</div>';
                return;
            }

            snapshot.forEach((docSnap) => {
                const data = docSnap.data();
                const isMe = data.sender_role === 'admin';
                const timeText = formatTime(data.created_at);

                const messageWrapper = document.createElement('div');
                messageWrapper.className = isMe ? 'text-right' : 'text-left';
                messageWrapper.innerHTML = `
                    <div class="inline-block max-w-[75%] rounded-[22px] px-4 py-3 ${isMe ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-900'} shadow-sm mb-3">
                        <div class="text-[11px] font-semibold ${isMe ? 'text-slate-200' : 'text-slate-500'}">${isMe ? 'Admin' : escapeHtml(data.sender_name)}</div>
                        <p class="mt-2 whitespace-pre-wrap break-words">${escapeHtml(data.message)}</p>
                        ${timeText ? `<div class="mt-2 text-[10px] ${isMe ? 'text-slate-200/80' : 'text-slate-500'} text-right">${timeText}</div>` : ''}
                    </div>
                `;
                chatBox.appendChild(messageWrapper);
            });
            chatBox.scrollTo({ top: chatBox.scrollHeight, behavior: 'smooth' });
        });
    };

    window.sendMessage = async () => {
        if (!CURRENT_ROOM) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih user dulu',
                text: 'Silakan pilih user dari daftar di sebelah kiri untuk mengirim pesan.',
                timer: 2500,
                showConfirmButton: false
            });
            return;
        }

        const input = document.getElementById('message');
        const text = input.value.trim();
        if (!text) return;

        await addDoc(collection(db, 'chats', CURRENT_ROOM, 'messages'), {
            message: text,
            sender_id: USER_ID,
            sender_name: USERNAME,
            sender_role: ROLE,
            created_at: serverTimestamp()
        });

        await setDoc(doc(db, 'chats', CURRENT_ROOM), {
            last_message: text,
            updated_at: serverTimestamp()
        }, {
            merge: true
        });

        input.value = '';
    };

    document.getElementById('search-user').addEventListener('input', (e) => {
        renderUserList(e.target.value);
    });

    loadUsers();
</script>
<?= $this->endSection() ?>