<div id="evoting-chatbot"
     style="position: fixed; bottom: 20px; right: 20px; z-index: 9999; display: flex; flex-direction: column; align-items: flex-end; gap: 12px;">

    <!-- Jendela Chat (Terkunci lebar 360px & rapi di kanan bawah) -->
    <div id="chatbot-window"
         class="hidden bg-white rounded-2xl shadow-2xl border border-slate-200 overflow-hidden flex-col"
         style="width: min(360px, calc(100vw - 32px)); max-height: 500px;">

        <!-- Header -->
        <div class="bg-[#0B1F3A] px-4 py-3 flex items-center justify-between border-b-2 border-[#C9A227] shrink-0">
            <div class="flex items-center gap-2.5 min-w-0">
                <div class="w-8 h-8 rounded-full bg-[#C9A227] text-[#0B1F3A] flex items-center justify-center font-extrabold text-xs shrink-0">
                    AI
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-bold text-white leading-tight truncate">Asisten E-Voting FH</p>
                    <p class="text-[10px] text-emerald-300 leading-tight">Online &bull; Siap membantu</p>
                </div>
            </div>
            <button type="button" id="chatbot-close"
                    class="text-slate-300 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer shrink-0"
                    aria-label="Tutup chat">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <!-- Area Pesan -->
        <div id="chatbot-messages"
             class="p-4 space-y-3 overflow-y-auto text-xs bg-slate-50"
             style="height: 300px;">
            <div class="flex justify-start">
                <div class="bg-white border border-slate-200 text-slate-700 rounded-2xl rounded-tl-sm px-3.5 py-2.5 leading-relaxed shadow-sm"
                     style="max-width: 85%;">
                    Halo! Saya asisten virtual <strong>E-Voting FH UNSIKA</strong>. Ada yang bisa saya bantu seputar jadwal pemilihan, cara login, atau registrasi ulang DPS ke DPT?
                </div>
            </div>
        </div>

        <!-- Form Input -->
        <form id="chatbot-form" class="p-3 bg-white border-t border-slate-200 flex items-center gap-2 shrink-0">
            <input id="chatbot-input" type="text" maxlength="500" required
                   placeholder="Tulis pertanyaan Anda..."
                   class="flex-1 min-w-0 rounded-xl border border-slate-300 px-3.5 py-2 text-xs text-slate-800 focus:border-[#0B1F3A] focus:ring-2 focus:ring-[#0B1F3A]/20 focus:outline-none">
            <button id="chatbot-send" type="submit"
                    class="px-3.5 py-2 rounded-xl bg-[#0B1F3A] hover:bg-[#132F56] text-[#C9A227] font-bold text-xs transition cursor-pointer shrink-0">
                Kirim
            </button>
        </form>
    </div>

    <!-- Tombol Bulat Floating (Ukuran compact di pojok kanan bawah) -->
    <button type="button" id="chatbot-toggle"
            class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-[#0B1F3A] hover:bg-[#132F56] text-white shadow-xl border-2 border-[#C9A227] transition cursor-pointer"
            style="width: fit-content;">
        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#C9A227] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
        </svg>
        <span class="text-xs font-bold whitespace-nowrap">Tanya Asisten</span>
    </button>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('chatbot-toggle');
        const closeBtn = document.getElementById('chatbot-close');
        const win = document.getElementById('chatbot-window');
        const form = document.getElementById('chatbot-form');
        const input = document.getElementById('chatbot-input');
        const sendBtn = document.getElementById('chatbot-send');
        const messages = document.getElementById('chatbot-messages');

        const appendMessage = (text, isUser = false) => {
            const wrap = document.createElement('div');
            wrap.className = `flex ${isUser ? 'justify-end' : 'justify-start'}`;

            const bubble = document.createElement('div');
            bubble.className = isUser
                ? 'bg-[#0B1F3A] text-white rounded-2xl rounded-tr-sm px-3.5 py-2.5 leading-relaxed shadow-sm whitespace-pre-line'
                : 'bg-white border border-slate-200 text-slate-700 rounded-2xl rounded-tl-sm px-3.5 py-2.5 leading-relaxed shadow-sm whitespace-pre-line';
            bubble.style.maxWidth = '85%';

            if (isUser) {
                bubble.textContent = text;
            } else {
                // Escape HTML dulu agar aman dari XSS, lalu ubah **teks** menjadi <strong>teks</strong>
                const safeHtml = text
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/\*\*(.+?)\*\*/g, '<strong>$1</strong>');
                bubble.innerHTML = safeHtml;
            }

            wrap.appendChild(bubble);
            messages.appendChild(wrap);
            messages.scrollTop = messages.scrollHeight;
            return wrap;
        };

        const toggleWindow = () => {
            const isHidden = win.classList.contains('hidden');
            if (isHidden) {
                win.classList.remove('hidden');
                win.classList.add('flex');
                input.focus();
            } else {
                win.classList.add('hidden');
                win.classList.remove('flex');
            }
        };

        toggleBtn?.addEventListener('click', toggleWindow);
        closeBtn?.addEventListener('click', () => {
            win.classList.add('hidden');
            win.classList.remove('flex');
        });

        form?.addEventListener('submit', async (e) => {
            e.preventDefault();
            const text = input.value.trim();
            if (!text) return;

            appendMessage(text, true);
            input.value = '';
            input.disabled = true;
            sendBtn.disabled = true;

            const loadingBubble = appendMessage('Sedang mengetik...', false);

            try {
                const res = await fetch(@json(route('chatbot.ask')), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': @json(csrf_token()),
                    },
                    body: JSON.stringify({ message: text }),
                });

                const data = await res.json().catch(() => ({}));
                loadingBubble.remove();

                if (!res.ok && !data.reply) {
                    appendMessage(`Terjadi kendala (${res.status}). Pastikan GEMINI_API_KEY di .env sudah diisi.`, false);
                } else {
                    appendMessage(data.reply || 'Maaf, tidak ada respons dari asisten.', false);
                }
            } catch {
                loadingBubble.remove();
                appendMessage('Koneksi bermasalah. Silakan coba lagi.', false);
            } finally {
                input.disabled = false;
                sendBtn.disabled = false;
                input.focus();
            }
        });
    });
</script>