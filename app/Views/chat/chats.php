<?= $this->extend('layouts/app') ?>
<?= $this->section('content') ?>

<div class="max-w-4xl mx-auto bg-white rounded-3xl shadow-xl border border-slate-200 overflow-hidden">
    <div class="bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-700 px-6 py-5 text-white">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-sm uppercase tracking-[0.3em] text-slate-300">Dukungan Langsung</p>
                <h2 class="text-3xl font-semibold">Chat dengan Admin</h2>
            </div>
            <div class="rounded-2xl bg-white/10 px-4 py-3 text-sm text-slate-100">
                Masuk sebagai <span class="font-semibold text-white"><?= esc($username) ?></span>
            </div>
        </div>
    </div>

    <div class="p-6 bg-slate-50">
        <div id="chat-box" class="min-h-[420px] max-h-[560px] overflow-y-auto space-y-4 rounded-3xl bg-white p-5 border border-slate-200 shadow-sm"></div>

        <div class="mt-5 rounded-3xl bg-white p-5 border border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row gap-3">
                <input id="message" type="text" placeholder="Tulis pesanmu..." class="flex-1 rounded-2xl border border-slate-300 px-4 py-3 text-slate-700 focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200 outline-none" />
                <button onclick="sendMessage()" class="inline-flex items-center justify-center rounded-2xl bg-indigo-600 px-6 py-3 text-base font-semibold text-white transition hover:bg-indigo-700">Kirim</button>
            </div>
            <p class="mt-3 text-sm text-slate-500">Tekan Enter untuk mengirim pesan secara cepat.</p>
        </div>
    </div>
</div>

<!-- 🔥 SESSION USER -->
<script>
  const USER_ID = "<?= $user_id ?>";
  const USERNAME = "<?= $username ?>";
  const ROLE = "<?= $role ?>";

  // ✅ ROOM DINAMIS (INI YANG PENTING)
  const ROOM_ID = "user_" + USER_ID;
</script>

<script type="module">
  // ================= IMPORT FIREBASE =================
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
    appId: "1:29761040885:web:d6e7108e40dba21db930bc",
    measurementId: "G-V95WYYWTKY"
  };

  // ================= INIT =================
  const app = initializeApp(firebaseConfig);
  const db = getFirestore(app);

  // ================= INIT ROOM (AUTO CREATE) =================
  await setDoc(doc(db, "chats", ROOM_ID), {
    name: USERNAME,
    user_id: USER_ID,
    updated_at: serverTimestamp()
  }, {
    merge: true
  });

  const escapeHtml = (text) => {
    if (!text) return "";
    return text
      .toString()
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#039;");
  };

  const formatTime = (timestamp) => {
    if (!timestamp) return "";
    const date = timestamp.toDate ? timestamp.toDate() : new Date(timestamp);
    return new Intl.DateTimeFormat('id-ID', {
      hour: '2-digit',
      minute: '2-digit'
    }).format(date);
  };

  // ================= REALTIME LISTENER =================
  const q = query(
    collection(db, "chats", ROOM_ID, "messages"),
    orderBy("created_at")
  );

  onSnapshot(q, (snapshot) => {
    const chatBox = document.getElementById("chat-box");
    chatBox.innerHTML = "";

    snapshot.forEach((docSnap) => {
      const data = docSnap.data();
      const isMe = data.sender_id == USER_ID;
      const timeText = formatTime(data.created_at);

      const div = document.createElement("div");
      div.className = isMe ? "text-right" : "text-left";
      div.innerHTML = `
      <div class="inline-block max-w-[70%] rounded-[22px] px-4 py-3 ${isMe ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-900'} shadow-sm">
        <div class="text-[11px] font-semibold ${isMe ? 'text-slate-200' : 'text-slate-500'}">${isMe ? 'Kamu' : escapeHtml(data.sender_name)}</div>
        <p class="mt-2 whitespace-pre-wrap break-words">${escapeHtml(data.message)}</p>
        ${timeText ? `<div class="mt-2 text-[10px] ${isMe ? 'text-slate-200/80' : 'text-slate-500'} text-right">${timeText}</div>` : ''}
      </div>
    `;

      chatBox.appendChild(div);
    });

    chatBox.scrollTo({
      top: chatBox.scrollHeight,
      behavior: "smooth"
    });
  });

  // ================= SEND MESSAGE =================
  window.sendMessage = async function() {
    const input = document.getElementById("message");
    const text = input.value.trim();

    if (!text) {
      Swal.fire({
        icon: 'warning',
        title: 'Pesan kosong',
        text: 'Silakan ketik sesuatu sebelum mengirim.',
        timer: 2000,
        showConfirmButton: false
      });
      return;
    }

    await addDoc(collection(db, "chats", ROOM_ID, "messages"), {
      message: text,
      sender_id: USER_ID,
      sender_name: USERNAME,
      sender_role: ROLE,
      created_at: serverTimestamp()
    });

    // 🔥 update last message (buat admin list)
    await setDoc(doc(db, "chats", ROOM_ID), {
      last_message: text,
      updated_at: serverTimestamp()
    }, {
      merge: true
    });

    input.value = "";
  };

  // ================= ENTER TO SEND =================
  document.getElementById("message").addEventListener("keydown", function(e) {
    if (e.key === "Enter" && !e.shiftKey) {
      e.preventDefault();
      sendMessage();
    }
  });
</script>

<?= $this->endSection() ?>