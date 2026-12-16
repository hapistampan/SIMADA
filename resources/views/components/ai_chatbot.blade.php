<!-- Aida Bot - Full-Screen Chatbot Component -->
<div id="ai-chat-root">
    <!-- Floating Launcher Trigger Button -->
    <button id="ai-launcher-btn" class="ai-launcher" title="Tanya Aida Bot" onclick="toggleAiChat()">
        <div class="ai-launcher-inner">
            <img src="{{ asset('images/aida-bot-avatar.png') }}" alt="Aida Bot" class="ai-launcher-avatar">
            <span class="ai-launcher-label">Tanya Aida</span>
        </div>
        <span class="ai-badge-gemini" title="Didukung oleh Google Gemini">AI</span>
    </button>

    <!-- Full-Screen AI Chat Workspace -->
    <div id="ai-chat-modal" class="ai-fullscreen-shell hidden" role="dialog" aria-modal="true" aria-label="Aida Bot">
        <!-- Top Navigation Bar -->
        <header class="ai-topbar">
            <div class="ai-topbar-left">
                <button type="button" onclick="toggleAiChat()" class="ai-back-btn" title="Kembali ke Dashboard">
                    <i class='bx bx-arrow-back'></i>
                    <span>Kembali</span>
                </button>
                <div class="ai-brand">
                    <img src="{{ asset('images/branding/favicon-smk-darul-amal.webp') }}" alt="Logo SMK Darul Amal" class="ai-brand-logo" onerror="this.src='{{ asset('images/logo.png') }}'">
                    <div class="ai-brand-text">
                        <span class="ai-brand-title">Aida Bot</span>
                        <span class="ai-brand-subtitle">ASISTEN AI &bull; SMK DARUL AMAL</span>
                    </div>
                </div>
            </div>

            <div class="ai-topbar-right">
                <div class="ai-topbar-pill" id="ai-tier-status">
                    <i class='bx bx-chip'></i>
                    <span>Tiered AI &bull; Terhubung DB</span>
                </div>
                <div class="ai-topbar-user">
                    <i class='bx bx-user-circle'></i>
                    <span>{{ auth()->user()->name }}</span>
                </div>
            </div>
        </header>

        <!-- Main 2-Column Workspace -->
        <div class="ai-workspace">
            <!-- Left Sidebar -->
            <aside class="ai-sidebar-card">
                <div class="ai-sidebar-scroll">
                    <!-- Eksplor Cepat Section -->
                    <div class="ai-sidebar-section">
                        <div class="ai-section-label">EKSPLOR CEPAT</div>
                        <div id="ai-suggestions-container" class="ai-quick-list">
                            <!-- Dynamic suggestion buttons inserted by JS -->
                        </div>
                    </div>

                    <!-- Status & Info Section -->
                    <div class="ai-sidebar-section">
                        <div class="ai-section-label">STATUS ASISTEN</div>
                        <div class="ai-status-card">
                            <div class="ai-status-card-info">
                                <div class="ai-status-card-title">
                                    @if(auth()->user()->role === 'siswa')
                                        Konsultan SMART &amp; Siswa
                                    @elseif(auth()->user()->role === 'guru')
                                        Asisten Guru &amp; KBM
                                    @elseif(auth()->user()->role === 'kepala_sekolah')
                                        Asisten Eksekutif
                                    @else
                                        Asisten Administrator
                                    @endif
                                </div>
                                <div class="ai-status-card-sub" id="ai-quota-badge">Sisa Kuota: -</div>
                            </div>
                            <span class="ai-live-dot" title="Online &amp; Terhubung DB"></span>
                        </div>
                    </div>
                </div>

                <div class="ai-sidebar-footer">
                    SMK Darul Amal &bull; Portal Akademik
                </div>
            </aside>

            <!-- Right Main Chat Panel -->
            <section class="ai-chat-panel">
                <!-- Chat Panel Header -->
                <div class="ai-panel-header">
                    <div class="ai-panel-header-left">
                        <div class="ai-panel-avatar">
                            <img src="{{ asset('images/aida-bot-avatar.png') }}" alt="Aida Bot">
                        </div>
                        <div class="ai-panel-meta">
                            <div class="ai-panel-title-row">
                                <h3>Aida Bot</h3>
                                <span class="ai-online-badge">
                                    <span class="ai-online-badge-dot"></span> Online
                                </span>
                            </div>
                            <p class="ai-panel-subtitle">Konsultasi akademik, absensi, jadwal &amp; perhitungan SPK SMART</p>
                        </div>
                    </div>

                    <button type="button" onclick="clearAiChat()" class="ai-reset-btn" title="Bersihkan Percakapan">
                        <i class='bx bx-refresh'></i>
                        <span>Reset Chat</span>
                    </button>
                </div>

                <!-- Messages Area -->
                <div id="ai-messages-list" class="ai-messages-body">
                    <!-- Initial Welcome Message from AI -->
                    <div class="ai-msg ai-msg-bot">
                        <div class="ai-msg-avatar"><img src="{{ asset('images/aida-bot-avatar.png') }}" alt="Aida Bot"></div>
                        <div class="ai-msg-content">
                            <div class="ai-msg-meta">
                                <span class="ai-msg-sender">Aida Bot</span>
                                <span class="ai-msg-time">Sekarang</span>
                            </div>
                            <div class="ai-msg-bubble">
                                <p>Halo, <strong>{{ auth()->user()->name }}</strong>! 👋</p>
                                <p>Saya adalah <strong>Aida Bot</strong>, asisten resmi SMK Darul Amal yang terhubung dengan data akademik Anda. Saya siap membantu dengan:</p>
                                <ul>
                                    @if(auth()->user()->role === 'siswa')
                                        <li>🏆 <strong>Analisis Peringkat SPK SMART</strong> &amp; tips kenaikan skor</li>
                                        <li>📅 <strong>Rekap Kehadiran</strong> &amp; pemantauan alpa</li>
                                        <li>📚 <strong>Bantuan Belajar</strong> &amp; materi kurikulum kejuruan</li>
                                        <li>🎖️ <strong>Panduan Sertifikat &amp; Prestasi</strong> lomba</li>
                                    @elseif(auth()->user()->role === 'guru')
                                        <li>📋 Rangkuman jadwal mengajar &amp; presensi kelas</li>
                                        <li>🎯 Panduan penilaian SMART &amp; pembobotan kriteria</li>
                                        <li>🔒 Informasi status kunci nilai rapor</li>
                                    @elseif(auth()->user()->role === 'kepala_sekolah')
                                        <li>📊 Ringkasan eksekutif kehadiran hari ini</li>
                                        <li>🌟 Top 5 siswa berprestasi metode SMART</li>
                                        <li>📈 Statistik capaian akademik &amp; non-akademik</li>
                                    @else
                                        <li>⚙️ Manajemen data sekolah, kelas, &amp; jadwal</li>
                                        <li>🔍 Monitoring sistem presensi &amp; metode SMART</li>
                                    @endif
                                </ul>
                                <p class="ai-welcome-hint">
                                    Silakan pilih salah satu menu <strong>Eksplor Cepat</strong> di sebelah kiri atau ketik pertanyaan Anda di bawah!
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Typing Indicator -->
                <div id="ai-typing-indicator" class="ai-typing hidden">
                    <div class="ai-msg-avatar"><img src="{{ asset('images/aida-bot-avatar.png') }}" alt="Aida Bot"></div>
                    <div class="ai-typing-bubble">
                        <span class="dot"></span>
                        <span class="dot"></span>
                        <span class="dot"></span>
                    </div>
                    <span class="ai-typing-text">Aida Bot sedang menyusun jawaban...</span>
                </div>

                <!-- Chat Input Footer -->
                <form id="ai-chat-form" onsubmit="event.preventDefault(); sendAiMessage();" class="ai-chat-footer">
                    <div class="ai-input-bar">
                        <div class="ai-input-icon">
                            <i class='bx bx-message-square-dots'></i>
                        </div>
                        <textarea
                            id="ai-user-input"
                            rows="1"
                            placeholder="Tanyakan tentang SMART, absensi, jadwal, nilai..."
                            onkeydown="handleAiInputKey(event)"
                            oninput="autoResizeAiInput(this)"
                            required
                        ></textarea>
                        <button type="submit" id="ai-send-btn" class="ai-send-btn" title="Kirim Pesan">
                            <span>Kirim</span>
                            <i class='bx bxs-send'></i>
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</div>

<style>
    /* ==========================================================================
       Visibility Rules
       ========================================================================== */
    .hidden,
    #ai-chat-modal.hidden,
    #ai-typing-indicator.hidden {
        display: none !important;
    }

    /* ==========================================================================
       AI Floating Button (Institutional Deep Navy & Royal Gold)
       ========================================================================== */
    .ai-launcher {
        position: fixed;
        bottom: 24px;
        right: 24px;
        z-index: 9998;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        background: var(--deep-navy, #060F1F);
        color: #ffffff;
        border: 1px solid rgba(213, 164, 58, 0.4);
        border-radius: 9999px;
        padding: 0.7rem 1.2rem 0.7rem 0.95rem;
        cursor: pointer;
        box-shadow: 0 10px 15px -3px rgba(6, 15, 31, 0.35);
        transition: all 0.2s ease;
        font-family: inherit;
    }

    .ai-launcher:hover {
        background: var(--primary-navy, #0A1E39);
        border-color: var(--royal-gold, #D5A43A);
        transform: translateY(-2px);
        box-shadow: 0 15px 20px -3px rgba(6, 15, 31, 0.4);
    }

    .ai-launcher-inner {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .ai-launcher-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        object-fit: cover;
        border: 1.5px solid var(--royal-gold, #D5A43A);
        background: #1D4ED8;
        flex-shrink: 0;
        animation: aiBotBounce 2.5s ease-in-out infinite;
    }

    @keyframes aiBotBounce {
        0%, 100% { transform: translateY(0); }
        50% { transform: translateY(-3px); }
    }

    .ai-launcher-label {
        font-weight: 700;
        font-size: 0.925rem;
        letter-spacing: -0.01em;
    }

    .ai-badge-gemini {
        background: var(--royal-gold, #D5A43A);
        color: var(--deep-navy, #060F1F);
        padding: 0.15rem 0.5rem;
        border-radius: 999px;
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        border: 1px solid rgba(213, 164, 58, 0.5);
    }

    /* ==========================================================================
       Full-Screen Shell (Darul Amal Theme: Warm Ivory, White, Navy, Royal Gold)
       ========================================================================== */
    .ai-fullscreen-shell {
        position: fixed;
        inset: 0;
        width: 100vw;
        height: 100vh;
        z-index: 9999;
        background: var(--warm-ivory, #F5F3ED);
        color: var(--text-main, #0A1E39);
        display: flex;
        flex-direction: column;
        font-family: var(--font-family, 'Plus Jakarta Sans', sans-serif);
        animation: aiShellFadeIn 0.18s ease-out;
    }

    @keyframes aiShellFadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }

    /* Top Bar */
    .ai-topbar {
        height: 68px;
        flex-shrink: 0;
        background: var(--surface, #FFFFFF);
        border-bottom: 1px solid var(--border, #E2E8F0);
        padding: 0 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
    }

    .ai-topbar-left {
        display: flex;
        align-items: center;
        gap: 1rem;
    }

    .ai-back-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.5rem 0.95rem;
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 9999px;
        color: var(--text-main, #0A1E39);
        font-size: 0.85rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
    }

    .ai-back-btn:hover {
        background: var(--warm-ivory, #F5F3ED);
        border-color: var(--royal-gold, #D5A43A);
        color: var(--primary-navy, #0A1E39);
    }

    .ai-brand {
        display: flex;
        align-items: center;
        gap: 0.7rem;
    }

    .ai-brand-logo {
        width: 36px;
        height: 36px;
        border-radius: 0.5rem;
        object-fit: cover;
        border: 1px solid var(--border, #E2E8F0);
    }

    .ai-brand-text {
        display: flex;
        flex-direction: column;
        line-height: 1.2;
    }

    .ai-brand-title {
        font-size: 1.05rem;
        font-weight: 800;
        color: var(--primary-navy, #0A1E39);
        letter-spacing: -0.02em;
    }

    .ai-brand-subtitle {
        font-size: 0.65rem;
        font-weight: 700;
        color: var(--royal-gold-hover, #B88926);
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .ai-topbar-right {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .ai-topbar-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.45rem 0.85rem;
        background: var(--warm-ivory, #F5F3ED);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 9999px;
        font-size: 0.78rem;
        font-weight: 600;
        color: var(--text-secondary, #334155);
    }

    .ai-topbar-pill i {
        color: var(--royal-gold-hover, #B88926);
        font-size: 0.95rem;
    }

    .ai-topbar-user {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.45rem 0.95rem;
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 9999px;
        font-size: 0.8rem;
        font-weight: 700;
        color: var(--primary-navy, #0A1E39);
    }

    .ai-topbar-user i {
        color: var(--royal-gold, #D5A43A);
        font-size: 1.1rem;
    }

    /* Main 2-Column Grid */
    .ai-workspace {
        flex: 1;
        min-height: 0;
        display: grid;
        grid-template-columns: 300px 1fr;
        gap: 1.25rem;
        padding: 1.25rem 1.5rem;
        max-width: 1560px;
        width: 100%;
        margin: 0 auto;
        box-sizing: border-box;
    }

    /* Left Sidebar Card */
    .ai-sidebar-card {
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 1rem;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        overflow: hidden;
        box-shadow: var(--shadow-xs, 0 1px 2px rgba(6, 15, 31, 0.04));
    }

    .ai-sidebar-scroll {
        flex: 1;
        overflow-y: auto;
        padding: 1.15rem;
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .ai-section-label {
        font-size: 0.7rem;
        font-weight: 800;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--royal-gold-hover, #B88926);
        margin-bottom: 0.75rem;
    }

    .ai-quick-list {
        display: flex;
        flex-direction: column;
        gap: 0.55rem;
    }

    .ai-quick-btn {
        width: 100%;
        text-align: left;
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.75rem 0.9rem;
        background: var(--surface-hover, #FAF9F5);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 0.75rem;
        color: var(--text-main, #0A1E39);
        font-size: 0.82rem;
        font-weight: 600;
        line-height: 1.35;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
    }

    .ai-quick-btn i {
        color: var(--royal-gold-hover, #B88926);
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .ai-quick-btn:hover {
        background: var(--gold-subtle, rgba(213, 164, 58, 0.12));
        border-color: var(--royal-gold, #D5A43A);
        color: var(--primary-navy, #0A1E39);
        transform: translateX(2px);
    }

    .ai-status-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.75rem;
        padding: 0.85rem 0.95rem;
        background: var(--surface-hover, #FAF9F5);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 0.75rem;
    }

    .ai-status-card-title {
        font-size: 0.84rem;
        font-weight: 700;
        color: var(--primary-navy, #0A1E39);
    }

    .ai-status-card-sub {
        font-size: 0.74rem;
        color: var(--text-muted, #64748B);
        margin-top: 0.2rem;
        font-weight: 600;
    }

    .ai-live-dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--success, #15803D);
        box-shadow: 0 0 0 4px rgba(21, 128, 61, 0.15);
        flex-shrink: 0;
    }

    .ai-sidebar-footer {
        padding: 0.85rem 1.15rem;
        border-top: 1px solid var(--border, #E2E8F0);
        font-size: 0.72rem;
        color: var(--text-muted, #64748B);
        text-align: center;
    }

    /* Right Main Chat Panel */
    .ai-chat-panel {
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 1rem;
        display: flex;
        flex-direction: column;
        min-height: 0;
        overflow: hidden;
        box-shadow: var(--shadow-xs, 0 1px 2px rgba(6, 15, 31, 0.04));
    }

    .ai-panel-header {
        padding: 1rem 1.35rem;
        border-bottom: 1px solid var(--border, #E2E8F0);
        background: var(--surface, #FFFFFF);
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-shrink: 0;
    }

    .ai-panel-header-left {
        display: flex;
        align-items: center;
        gap: 0.85rem;
    }

    .ai-panel-avatar {
        width: 44px;
        height: 44px;
        border-radius: 50%;
        overflow: hidden;
        border: 2px solid var(--royal-gold, #D5A43A);
        background: #1D4ED8;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ai-panel-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ai-panel-title-row {
        display: flex;
        align-items: center;
        gap: 0.55rem;
        flex-wrap: wrap;
    }

    .ai-panel-title-row h3 {
        margin: 0;
        font-size: 1rem;
        font-weight: 800;
        color: var(--primary-navy, #0A1E39);
        letter-spacing: -0.01em;
    }

    .ai-online-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.15rem 0.55rem;
        border-radius: 9999px;
        background: var(--success-subtle, #F0FDF4);
        border: 1px solid var(--success-border, #BBF7D0);
        color: var(--success, #15803D);
        font-size: 0.7rem;
        font-weight: 700;
    }

    .ai-online-badge-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: var(--success, #15803D);
    }

    .ai-panel-subtitle {
        margin: 0.15rem 0 0 0;
        font-size: 0.78rem;
        color: var(--text-muted, #64748B);
    }

    .ai-reset-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
        padding: 0.5rem 0.9rem;
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 0.65rem;
        color: var(--text-secondary, #334155);
        font-size: 0.8rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
        flex-shrink: 0;
    }

    .ai-reset-btn:hover {
        background: var(--warm-ivory, #F5F3ED);
        border-color: var(--royal-gold, #D5A43A);
        color: var(--primary-navy, #0A1E39);
    }

    /* Messages Area */
    .ai-messages-body {
        flex: 1;
        min-height: 0;
        overflow-y: auto;
        padding: 1.5rem;
        background: var(--surface-hover, #FAF9F5);
        display: flex;
        flex-direction: column;
        gap: 1.15rem;
        scroll-behavior: smooth;
    }

    .ai-msg {
        display: flex;
        gap: 0.75rem;
        max-width: 82%;
        animation: aiMsgSlide 0.18s ease-out;
    }

    @keyframes aiMsgSlide {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .ai-msg-bot {
        align-self: flex-start;
    }

    .ai-msg-user {
        align-self: flex-end;
        flex-direction: row-reverse;
    }

    .ai-msg-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        overflow: hidden;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
        margin-top: 0.1rem;
    }

    .ai-msg-bot .ai-msg-avatar {
        background: #1D4ED8;
        border: 1.5px solid rgba(213, 164, 58, 0.65);
    }

    .ai-msg-bot .ai-msg-avatar img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .ai-msg-user .ai-msg-avatar {
        display: none;
    }

    .ai-msg-content {
        display: flex;
        flex-direction: column;
        gap: 0.3rem;
        min-width: 0;
    }

    .ai-msg-meta {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.74rem;
    }

    .ai-msg-sender {
        font-weight: 700;
        color: var(--royal-gold-hover, #B88926);
    }

    .ai-msg-time {
        color: var(--text-muted, #64748B);
    }

    .ai-msg-bubble {
        padding: 0.95rem 1.15rem;
        border-radius: 1rem;
        font-size: 0.9rem;
        line-height: 1.6;
        word-wrap: break-word;
    }

    .ai-msg-bot .ai-msg-bubble {
        background: var(--surface, #FFFFFF);
        color: var(--text-main, #0A1E39);
        border: 1px solid var(--border, #E2E8F0);
        border-top-left-radius: 0.25rem;
        box-shadow: var(--shadow-xs, 0 1px 2px rgba(6, 15, 31, 0.04));
    }

    .ai-msg-user .ai-msg-bubble {
        background: var(--deep-navy, #060F1F);
        color: #FFFFFF;
        border: 1px solid var(--primary-navy, #0A1E39);
        border-bottom-right-radius: 0.25rem;
        box-shadow: var(--shadow-sm, 0 1px 3px rgba(6, 15, 31, 0.08));
    }

    .ai-msg-bubble p {
        margin: 0 0 0.55rem 0;
    }

    .ai-msg-bubble p:last-child {
        margin-bottom: 0;
    }

    .ai-msg-bubble ul,
    .ai-msg-bubble ol {
        margin: 0.4rem 0 0.6rem 0;
        padding-left: 1.25rem;
    }

    .ai-msg-bubble li {
        margin-bottom: 0.3rem;
    }

    .ai-msg-bubble code {
        background: rgba(10, 30, 57, 0.07);
        padding: 0.1rem 0.35rem;
        border-radius: 0.3rem;
        font-size: 0.84em;
    }

    .ai-msg-heading {
        margin: 0.65rem 0 0.35rem 0;
        font-weight: 700;
        color: var(--primary-navy, #0A1E39);
    }

    .ai-divider {
        border: 0;
        border-top: 1px dashed var(--border, #E2E8F0);
        margin: 0.65rem 0;
    }

    .ai-welcome-hint {
        margin-top: 0.75rem !important;
        padding-top: 0.65rem;
        border-top: 1px dashed var(--border, #E2E8F0);
        font-size: 0.82rem;
        color: var(--text-muted, #64748B);
    }

    .ai-notice-tag {
        display: inline-block;
        margin-top: 0.55rem;
        padding: 0.2rem 0.55rem;
        border-radius: 9999px;
        background: var(--gold-subtle, rgba(213, 164, 58, 0.12));
        color: var(--royal-gold-hover, #B88926);
        font-size: 0.72rem;
        font-weight: 700;
    }

    /* Typing Indicator */
    .ai-typing {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        padding: 0.6rem 1.5rem;
        background: var(--surface-hover, #FAF9F5);
    }

    .ai-typing-bubble {
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.55rem 0.85rem;
        background: var(--surface, #FFFFFF);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 0.85rem;
    }

    .ai-typing-bubble .dot {
        width: 7px;
        height: 7px;
        border-radius: 50%;
        background: var(--royal-gold, #D5A43A);
        animation: aiTypingDot 1.2s infinite ease-in-out;
    }

    .ai-typing-bubble .dot:nth-child(2) { animation-delay: 0.15s; }
    .ai-typing-bubble .dot:nth-child(3) { animation-delay: 0.3s; }

    @keyframes aiTypingDot {
        0%, 80%, 100% { transform: scale(0.75); opacity: 0.45; }
        40% { transform: scale(1); opacity: 1; }
    }

    .ai-typing-text {
        font-size: 0.78rem;
        color: var(--text-muted, #64748B);
    }

    /* Input Footer */
    .ai-chat-footer {
        padding: 0.95rem 1.35rem 1.1rem;
        background: var(--surface, #FFFFFF);
        border-top: 1px solid var(--border, #E2E8F0);
        flex-shrink: 0;
    }

    .ai-input-bar {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        background: var(--surface-hover, #FAF9F5);
        border: 1px solid var(--border, #E2E8F0);
        border-radius: 0.95rem;
        padding: 0.45rem 0.5rem 0.45rem 0.85rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }

    .ai-input-bar:focus-within {
        border-color: var(--royal-gold, #D5A43A);
        box-shadow: 0 0 0 3px rgba(213, 164, 58, 0.15);
        background: var(--surface, #FFFFFF);
    }

    .ai-input-icon {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background: var(--gold-subtle, rgba(213, 164, 58, 0.15));
        color: var(--royal-gold-hover, #B88926);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    .ai-input-bar textarea {
        flex: 1;
        border: none;
        outline: none;
        background: transparent;
        resize: none;
        font-family: inherit;
        font-size: 0.9rem;
        line-height: 1.45;
        color: var(--text-main, #0A1E39);
        max-height: 120px;
        padding: 0.3rem 0;
    }

    .ai-input-bar textarea::placeholder {
        color: var(--text-muted, #64748B);
    }

    .ai-send-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.6rem 1.15rem;
        border: none;
        border-radius: 0.7rem;
        background: var(--primary-navy, #0A1E39);
        color: #FFFFFF;
        font-size: 0.85rem;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.15s ease;
        font-family: inherit;
        flex-shrink: 0;
    }

    .ai-send-btn i {
        color: var(--royal-gold, #D5A43A);
        font-size: 1rem;
    }

    .ai-send-btn:hover {
        background: var(--deep-navy, #060F1F);
        box-shadow: 0 4px 10px rgba(6, 15, 31, 0.2);
    }

    /* Dark Mode Support */
    [data-theme="dark"] .ai-fullscreen-shell {
        background: #060F1F;
        color: #F8FAFC;
    }

    [data-theme="dark"] .ai-topbar,
    [data-theme="dark"] .ai-sidebar-card,
    [data-theme="dark"] .ai-chat-panel,
    [data-theme="dark"] .ai-panel-header,
    [data-theme="dark"] .ai-chat-footer,
    [data-theme="dark"] .ai-msg-bot .ai-msg-bubble {
        background: #0A1E39;
        border-color: #1E3A60;
        color: #F8FAFC;
    }

    [data-theme="dark"] .ai-messages-body,
    [data-theme="dark"] .ai-typing,
    [data-theme="dark"] .ai-quick-btn,
    [data-theme="dark"] .ai-status-card,
    [data-theme="dark"] .ai-input-bar,
    [data-theme="dark"] .ai-topbar-pill,
    [data-theme="dark"] .ai-topbar-user,
    [data-theme="dark"] .ai-back-btn,
    [data-theme="dark"] .ai-reset-btn {
        background: #0F294A;
        border-color: #1E3A60;
        color: #F8FAFC;
    }

    [data-theme="dark"] .ai-brand-title,
    [data-theme="dark"] .ai-panel-title-row h3,
    [data-theme="dark"] .ai-status-card-title,
    [data-theme="dark"] .ai-msg-heading,
    [data-theme="dark"] .ai-input-bar textarea {
        color: #F8FAFC;
    }

    [data-theme="dark"] .ai-msg-user .ai-msg-bubble {
        background: var(--royal-gold, #D5A43A);
        color: #060F1F;
        border-color: var(--royal-gold, #D5A43A);
    }

    [data-theme="dark"] .ai-send-btn {
        background: var(--royal-gold, #D5A43A);
        color: #060F1F;
    }

    [data-theme="dark"] .ai-send-btn i {
        color: #060F1F;
    }

    /* Responsive Mobile/Tablet */
    @media (max-width: 900px) {
        .ai-workspace {
            grid-template-columns: 1fr;
            grid-template-rows: auto 1fr;
            padding: 0.75rem;
            gap: 0.75rem;
        }

        .ai-sidebar-card {
            max-height: 190px;
        }

        .ai-sidebar-scroll {
            padding: 0.85rem;
            gap: 0.85rem;
        }

        .ai-quick-list {
            flex-direction: row;
            overflow-x: auto;
            padding-bottom: 0.25rem;
        }

        .ai-quick-btn {
            width: auto;
            white-space: nowrap;
            flex-shrink: 0;
        }

        .ai-sidebar-footer,
        .ai-topbar-pill {
            display: none;
        }

        .ai-msg {
            max-width: 94%;
        }
    }
</style>

<script>
    const AIDA_USER_ID = {{ auth()->id() ?? 0 }};
    const AIDA_OPEN_KEY = `aida_chat_open_${AIDA_USER_ID}`;
    const AIDA_CACHE_KEY = `aida_chat_cache_${AIDA_USER_ID}`;

    let aiConversationHistory = [];
    let isAiResponding = false;

    document.addEventListener("DOMContentLoaded", function() {
        loadAiSuggestions();
        loadAiHistory();

        if (localStorage.getItem(AIDA_OPEN_KEY) === '1') {
            const modal = document.getElementById('ai-chat-modal');
            if (modal) {
                modal.classList.remove('hidden');
                document.body.style.overflow = 'hidden';
                setTimeout(() => scrollAiToBottom(), 120);
            }
        }
    });

    document.addEventListener("keydown", function(e) {
        if (e.key === "Escape") {
            const modal = document.getElementById('ai-chat-modal');
            if (modal && !modal.classList.contains('hidden')) {
                toggleAiChat();
            }
        }
    });

    function getCurrentTimeLabel() {
        const now = new Date();
        return now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' });
    }

    function updateQuotaUi(quota, tier = null) {
        if (quota) {
            const badge = document.getElementById('ai-quota-badge');
            if (badge) {
                badge.textContent = `Sisa Kuota: ${quota.remaining}/${quota.limit}`;
                badge.style.color = quota.exceeded ? 'var(--danger, #B91C1C)' : 'var(--text-muted, #64748B)';
            }
        }
        if (tier) {
            const tierEl = document.getElementById('ai-tier-status');
            if (tierEl) {
                const tierLabel = tier === 'tier2_standard'
                    ? 'Analitik (Flash)'
                    : (tier === 'tier1_lite' ? 'Cepat (Flash-Lite)' : 'Lokal (0 Token)');
                tierEl.innerHTML = `<i class='bx bx-chip'></i><span>Mode: ${tierLabel} &bull; Terhubung DB</span>`;
            }
        }
    }

    function saveAiCache(messages) {
        try {
            localStorage.setItem(AIDA_CACHE_KEY, JSON.stringify(messages.slice(-100)));
        } catch (e) {
            console.warn('Could not save Aida cache:', e);
        }
    }

    function getAiCache() {
        try {
            const raw = localStorage.getItem(AIDA_CACHE_KEY);
            return raw ? JSON.parse(raw) : [];
        } catch (e) {
            return [];
        }
    }

    function renderAiMessagesList(messages) {
        const list = document.getElementById('ai-messages-list');
        if (!list) return;
        const welcomeMsg = list.firstElementChild;
        list.innerHTML = '';
        if (welcomeMsg) list.appendChild(welcomeMsg);

        aiConversationHistory = [];
        messages.forEach(msg => {
            appendAiBubble(msg.role, msg.text, null, msg.time || null, false);
            aiConversationHistory.push({ role: msg.role, text: msg.text });
        });
        if (aiConversationHistory.length > 6) {
            aiConversationHistory = aiConversationHistory.slice(-6);
        }
        scrollAiToBottom();
    }

    function loadAiHistory() {
        fetch("{{ route('ai.history') }}")
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    updateQuotaUi(data.quota);
                    if (Array.isArray(data.messages) && data.messages.length > 0) {
                        renderAiMessagesList(data.messages);
                        saveAiCache(data.messages);
                    } else {
                        const cached = getAiCache();
                        if (Array.isArray(cached) && cached.length > 0) {
                            renderAiMessagesList(cached);
                        }
                    }
                }
            })
            .catch(err => {
                console.error("Could not load AI history:", err);
                const cached = getAiCache();
                if (Array.isArray(cached) && cached.length > 0) {
                    renderAiMessagesList(cached);
                }
            });
    }

    function toggleAiChat(initialPrompt = null) {
        const modal = document.getElementById('ai-chat-modal');
        const isOpen = !modal.classList.contains('hidden');

        if (isOpen && !initialPrompt) {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
            localStorage.setItem(AIDA_OPEN_KEY, '0');
        } else {
            modal.classList.remove('hidden');
            document.body.style.overflow = 'hidden';
            localStorage.setItem(AIDA_OPEN_KEY, '1');
            setTimeout(() => {
                document.getElementById('ai-user-input').focus();
                scrollAiToBottom();
            }, 80);

            if (initialPrompt) {
                const input = document.getElementById('ai-user-input');
                input.value = initialPrompt;
                sendAiMessage();
            }
        }
    }

    function loadAiSuggestions() {
        fetch("{{ route('ai.suggestions') }}")
            .then(res => res.json())
            .then(data => {
                if (data.success && data.suggestions) {
                    const container = document.getElementById('ai-suggestions-container');
                    container.innerHTML = '';
                    data.suggestions.forEach(text => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.className = 'ai-quick-btn';

                        const icon = document.createElement('i');
                        icon.className = 'bx bx-sparkles';

                        const span = document.createElement('span');
                        span.textContent = text;

                        btn.appendChild(icon);
                        btn.appendChild(span);
                        btn.onclick = () => {
                            document.getElementById('ai-user-input').value = text;
                            sendAiMessage();
                        };
                        container.appendChild(btn);
                    });
                }
            })
            .catch(err => console.error("Could not load AI suggestions:", err));
    }

    function autoResizeAiInput(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = (textarea.scrollHeight) + 'px';
    }

    function handleAiInputKey(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendAiMessage();
        }
    }

    function sendAiMessage() {
        const input = document.getElementById('ai-user-input');
        const text = input.value.trim();
        if (!text || isAiResponding) return;

        isAiResponding = true;
        input.value = '';
        input.style.height = 'auto';

        appendAiBubble('user', text);

        document.getElementById('ai-typing-indicator').classList.remove('hidden');
        scrollAiToBottom();

        fetch("{{ route('ai.chat') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify({
                message: text,
                history: aiConversationHistory
            })
        })
        .then(res => res.json())
        .then(data => {
            document.getElementById('ai-typing-indicator').classList.add('hidden');
            isAiResponding = false;

            if (data.success && data.reply) {
                appendAiBubble('model', data.reply, data.notice);
                updateQuotaUi(data.quota, data.tier);
                aiConversationHistory.push({ role: 'user', text: text });
                aiConversationHistory.push({ role: 'model', text: data.reply });
                if (aiConversationHistory.length > 6) {
                    aiConversationHistory = aiConversationHistory.slice(-6);
                }
            } else {
                appendAiBubble('model', 'Maaf, terjadi kendala saat memproses jawaban. Silakan coba kembali sesaat lagi.');
            }
        })
        .catch(err => {
            console.error('AI Chat Error:', err);
            document.getElementById('ai-typing-indicator').classList.add('hidden');
            isAiResponding = false;
            appendAiBubble('model', 'Terjadi kesalahan jaringan saat menghubungi server AI. Mohon periksa koneksi internet Anda.');
        });
    }

    function appendAiBubble(role, content, notice = null, customTime = null, persistCache = true) {
        const list = document.getElementById('ai-messages-list');
        const msgDiv = document.createElement('div');
        msgDiv.className = role === 'user' ? 'ai-msg ai-msg-user' : 'ai-msg ai-msg-bot';
        const timeLabel = customTime || getCurrentTimeLabel();

        const avatar = document.createElement('div');
        avatar.className = 'ai-msg-avatar';
        avatar.innerHTML = role === 'user'
            ? "<i class='bx bx-user'></i>"
            : "<img src=\"{{ asset('images/aida-bot-avatar.png') }}\" alt=\"Aida Bot\">";

        const contentWrap = document.createElement('div');
        contentWrap.className = 'ai-msg-content';

        if (role !== 'user') {
            const meta = document.createElement('div');
            meta.className = 'ai-msg-meta';
            meta.innerHTML = `<span class="ai-msg-sender">Aida Bot</span><span class="ai-msg-time">${timeLabel}</span>`;
            contentWrap.appendChild(meta);
        }

        const bubble = document.createElement('div');
        bubble.className = 'ai-msg-bubble';
        bubble.innerHTML = formatAiMarkdown(content);

        if (notice) {
            const noticeSpan = document.createElement('span');
            noticeSpan.className = 'ai-notice-tag';
            noticeSpan.innerText = notice;
            bubble.appendChild(noticeSpan);
        }

        contentWrap.appendChild(bubble);
        msgDiv.appendChild(avatar);
        msgDiv.appendChild(contentWrap);
        list.appendChild(msgDiv);

        if (persistCache) {
            const cached = getAiCache();
            cached.push({ role: role, text: content, time: timeLabel });
            saveAiCache(cached);
        }

        scrollAiToBottom();
    }

    function scrollAiToBottom() {
        const list = document.getElementById('ai-messages-list');
        if (list) {
            list.scrollTop = list.scrollHeight;
        }
    }

    function clearAiChat() {
        if (confirm('Bersihkan percakapan dengan Aida Bot?')) {
            fetch("{{ route('ai.history.clear') }}", {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            })
            .then(res => res.json())
            .then(data => {
                aiConversationHistory = [];
                localStorage.removeItem(AIDA_CACHE_KEY);
                const list = document.getElementById('ai-messages-list');
                const firstMsg = list.firstElementChild;
                list.innerHTML = '';
                if (firstMsg) list.appendChild(firstMsg);
                if (data.quota) updateQuotaUi(data.quota);
            })
            .catch(err => console.error('Clear AI history failed:', err));
        }
    }

    /**
     * Advanced & Neat Markdown Formatter for Educational AI Chat
     * Handles: Headings, Bold, Italic, Inline Code, Unordered Lists, Numbered Lists, and Spacing.
     */
    function formatAiMarkdown(rawText) {
        if (!rawText) return '';

        let text = rawText
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;');

        text = text.replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>');
        text = text.replace(/__(.*?)__/g, '<strong>$1</strong>');
        text = text.replace(/(^|[^\*])\*([^\*]+)\*([^\*]|$)/g, '$1<em>$2</em>$3');
        text = text.replace(/`([^`]+)`/g, '<code>$1</code>');

        const lines = text.split(/\r?\n/);
        let html = '';
        let inUl = false;
        let inOl = false;

        lines.forEach(line => {
            const trimmed = line.trim();

            if (trimmed.startsWith('### ')) {
                if (inUl) { html += '</ul>'; inUl = false; }
                if (inOl) { html += '</ol>'; inOl = false; }
                html += `<h5 class="ai-msg-heading">${trimmed.substring(4)}</h5>`;
                return;
            }
            if (trimmed.startsWith('## ')) {
                if (inUl) { html += '</ul>'; inUl = false; }
                if (inOl) { html += '</ol>'; inOl = false; }
                html += `<h4 class="ai-msg-heading">${trimmed.substring(3)}</h4>`;
                return;
            }
            if (trimmed.startsWith('# ')) {
                if (inUl) { html += '</ul>'; inUl = false; }
                if (inOl) { html += '</ol>'; inOl = false; }
                html += `<h4 class="ai-msg-heading">${trimmed.substring(2)}</h4>`;
                return;
            }

            if (trimmed === '---' || trimmed === '***') {
                if (inUl) { html += '</ul>'; inUl = false; }
                if (inOl) { html += '</ol>'; inOl = false; }
                html += '<hr class="ai-divider">';
                return;
            }

            if (trimmed.match(/^[\*\-]\s+(.*)$/)) {
                if (inOl) { html += '</ol>'; inOl = false; }
                if (!inUl) {
                    html += '<ul>';
                    inUl = true;
                }
                const content = trimmed.replace(/^[\*\-]\s+/, '');
                html += `<li>${content}</li>`;
                return;
            }

            const olMatch = trimmed.match(/^(\d+)\.\s+(.*)$/);
            if (olMatch) {
                if (inUl) { html += '</ul>'; inUl = false; }
                if (!inOl) {
                    html += '<ol>';
                    inOl = true;
                }
                html += `<li>${olMatch[2]}</li>`;
                return;
            }

            if (inUl) { html += '</ul>'; inUl = false; }
            if (inOl) { html += '</ol>'; inOl = false; }

            if (trimmed.length > 0) {
                html += `<p>${trimmed}</p>`;
            }
        });

        if (inUl) html += '</ul>';
        if (inOl) html += '</ol>';

        return html;
    }
</script>
