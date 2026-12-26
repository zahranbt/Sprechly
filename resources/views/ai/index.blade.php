<x-app-layout>
    <x-slot name="header">
        <div class="hidden sm:flex items-center justify-between">
            <h2 class="font-display text-xl font-bold flex items-center gap-2">
                <svg class="w-5 h-5 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                    </path>
                </svg>
                AI Tutor Chat
            </h2>
        </div>
    </x-slot>

    {{-- ── Inline styles ──────────────────────────────────────────────────── --}}
    <style>
        /* Lock page scroll: only #messages-container should scroll on this page */
        html, body {
            height: 100%;
            height: 100dvh;
            margin: 0;
            padding: 0;
            overflow: hidden;
        }

        .min-h-screen {
            height: 100%;
            height: 100dvh;
            min-height: 0 !important;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }

        main {
            flex: 1;
            display: flex;
            flex-direction: column;
            min-height: 0;
            padding-bottom: 0 !important;
            overflow: hidden;
        }

        nav {
            flex-shrink: 0;
        }

        /* Chat layout */
        #chat-root {
            flex: 1;
            display: flex;
            height: 100%;
            min-height: 0;
            position: relative;
            overflow: hidden;
        }

        /* ── Sidebar ─────────────────────────────────────────────────────── */
        #sidebar {
            width: 260px;
            flex-shrink: 0;
            display: flex;
            flex-direction: column;
            border-right: 1px solid var(--color-brand-border, #e5e7eb);
            background: var(--color-brand-bg, #f8fafc);
            transition: transform .25s ease, width .25s ease;
        }

        #sidebar-header {
            padding: 12px;
            border-bottom: 1px solid var(--color-brand-border, #e5e7eb);
        }

        #session-list {
            flex: 1;
            overflow-y: auto;
            padding: 6px;
        }

        .session-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 10px;
            border-radius: 10px;
            cursor: pointer;
            transition: background .15s;
            user-select: none;
        }

        .session-item:hover { background: rgba(99,102,241,.08); }
        .session-item.active { background: rgba(99,102,241,.15); }

        .session-item .session-title {
            flex: 1;
            font-size: 13px;
            font-weight: 500;
            color: var(--color-brand-text, #1e293b);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .session-item .session-meta {
            font-size: 11px;
            color: var(--color-brand-text-secondary, #64748b);
            white-space: nowrap;
        }

        .session-delete-btn {
            opacity: 0;
            padding: 2px 4px;
            border-radius: 4px;
            color: #ef4444;
            font-size: 11px;
            transition: opacity .15s;
            background: none;
            border: none;
            cursor: pointer;
        }

        .session-item:hover .session-delete-btn { opacity: 1; }

        /* ── Chat area ───────────────────────────────────────────────────── */
        #chat-area {
            flex: 1;
            display: flex;
            flex-direction: column;
            overflow: hidden;
            background: #fff;
        }

        #chat-toolbar {
            padding: 10px 16px;
            border-bottom: 1px solid var(--color-brand-border, #e5e7eb);
            display: flex;
            align-items: center;
            gap: 10px;
            min-height: 52px;
        }

        #messages-container {
            flex: 1;
            overflow-y: auto;
            padding: 16px;
            scroll-behavior: smooth;
        }

        /* Bubble messages */
        .msg-row {
            display: flex;
            margin-bottom: 14px;
            animation: fadeSlideIn .2s ease;
        }

        .msg-row.user { justify-content: flex-end; }
        .msg-row.assistant { justify-content: flex-start; }

        @keyframes fadeSlideIn {
            from { opacity: 0; transform: translateY(8px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .msg-avatar {
            width: 30px;
            height: 30px;
            border-radius: 50%;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
        }

        .msg-row.user .msg-avatar {
            order: 2;
            margin-left: 8px;
            background: #6366f1;
            color: #fff;
        }

        .msg-row.assistant .msg-avatar {
            margin-right: 8px;
            background: linear-gradient(135deg, #6366f1, #8b5cf6);
            color: #fff;
        }

        .msg-bubble {
            max-width: 75%;
            padding: 10px 14px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.6;
            word-break: break-word;
            position: relative;
        }

        .msg-row.user .msg-bubble {
            background: #6366f1;
            color: #fff;
            border-bottom-right-radius: 4px;
        }

        .msg-row.assistant .msg-bubble {
            background: #f1f5f9;
            color: #1e293b;
            border-bottom-left-radius: 4px;
            border: 1px solid #e2e8f0;
        }

        .msg-bubble pre {
            white-space: pre-wrap;
            font-family: inherit;
            margin: 0;
        }

        /* Copy button on AI bubble */
        .copy-btn {
            position: absolute;
            top: 6px;
            right: 8px;
            font-size: 10px;
            opacity: 0;
            background: rgba(255,255,255,.8);
            border: 1px solid #e2e8f0;
            border-radius: 4px;
            padding: 1px 5px;
            cursor: pointer;
            transition: opacity .15s;
            color: #64748b;
        }

        .msg-row.assistant .msg-bubble:hover .copy-btn { opacity: 1; }

        /* Typing indicator */
        .typing-indicator {
            display: flex;
            align-items: center;
            gap: 4px;
            padding: 10px 14px;
            background: #f1f5f9;
            border-radius: 16px;
            border-bottom-left-radius: 4px;
            border: 1px solid #e2e8f0;
        }

        .typing-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            background: #94a3b8;
            animation: typingBounce 1s infinite;
        }

        .typing-dot:nth-child(2) { animation-delay: .15s; }
        .typing-dot:nth-child(3) { animation-delay: .3s; }

        @keyframes typingBounce {
            0%, 60%, 100% { transform: translateY(0); }
            30%            { transform: translateY(-6px); }
        }

        /* Input area */
        #input-area {
            border-top: 1px solid var(--color-brand-border, #e5e7eb);
            padding: 12px 14px;
            background: #fff;
        }

        #input-wrap {
            display: flex;
            align-items: flex-end;
            gap: 8px;
            background: #f8fafc;
            border: 1.5px solid #e2e8f0;
            border-radius: 14px;
            padding: 8px 10px;
            transition: border-color .2s;
        }

        #input-wrap:focus-within { border-color: #6366f1; }

        #msg-input {
            flex: 1;
            border: none;
            background: transparent;
            outline: none;
            font-size: 14px;
            resize: none;
            max-height: 130px;
            min-height: 22px;
            line-height: 1.5;
            color: #1e293b;
        }

        #send-btn {
            flex-shrink: 0;
            width: 34px;
            height: 34px;
            border-radius: 10px;
            background: #6366f1;
            color: #fff;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: background .15s, transform .1s;
        }

        #send-btn:hover:not(:disabled) { background: #4f46e5; }
        #send-btn:active:not(:disabled) { transform: scale(.95); }
        #send-btn:disabled { background: #c7d2fe; cursor: not-allowed; }

        /* ── Empty state ─────────────────────────────────────────────────── */
        #empty-state {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 16px;
            padding: 32px;
            text-align: center;
            overflow-y: auto;
        }

        /* ── New session panel ───────────────────────────────────────────── */
        #new-session-panel {
            background: #f8fafc;
            border-radius: 16px;
            padding: 20px;
            border: 1.5px solid #e2e8f0;
            max-width: 360px;
            width: 100%;
        }

        /* ── Mode badge ──────────────────────────────────────────────────── */
        .mode-badge {
            font-size: 11px;
            font-weight: 600;
            padding: 2px 8px;
            border-radius: 20px;
            background: rgba(99,102,241,.12);
            color: #4f46e5;
        }

        /* ── Delete Modal ─────────────────────────────────────────────────── */
        #delete-modal-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15,23,42,.55);
            backdrop-filter: blur(4px);
            z-index: 200;
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            pointer-events: none;
            transition: opacity .2s ease;
        }

        #delete-modal-backdrop.show {
            opacity: 1;
            pointer-events: all;
        }

        #delete-modal {
            background: #fff;
            border-radius: 20px;
            padding: 28px 24px 20px;
            width: 340px;
            max-width: calc(100vw - 32px);
            box-shadow: 0 24px 60px rgba(15,23,42,.2);
            transform: scale(.92) translateY(10px);
            transition: transform .25s cubic-bezier(.34,1.56,.64,1), opacity .2s ease;
            opacity: 0;
        }

        #delete-modal-backdrop.show #delete-modal {
            transform: scale(1) translateY(0);
            opacity: 1;
        }

        #delete-modal .modal-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: linear-gradient(135deg,#fee2e2,#fecaca);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 16px;
        }

        #delete-modal h4 {
            font-size: 17px;
            font-weight: 700;
            color: #1e293b;
            text-align: center;
            margin-bottom: 6px;
        }

        #delete-modal p {
            font-size: 13px;
            color: #64748b;
            text-align: center;
            margin-bottom: 22px;
            line-height: 1.5;
        }

        #delete-modal p strong {
            color: #334155;
            font-weight: 600;
        }

        .modal-actions {
            display: flex;
            gap: 10px;
        }

        .modal-btn {
            flex: 1;
            padding: 10px 0;
            border-radius: 12px;
            font-size: 14px;
            font-weight: 600;
            border: none;
            cursor: pointer;
            transition: background .15s, transform .1s;
        }

        .modal-btn:active { transform: scale(.97); }

        .modal-btn-cancel {
            background: #f1f5f9;
            color: #475569;
        }

        .modal-btn-cancel:hover { background: #e2e8f0; }

        .modal-btn-delete {
            background: #ef4444;
            color: #fff;
        }

        .modal-btn-delete:hover { background: #dc2626; }
        .modal-btn-delete:disabled { background: #fca5a5; cursor: not-allowed; }

        /* ── Mobile ──────────────────────────────────────────────────────── */
        @media (max-width: 640px) {
            header:has(h2) {
                display: none !important;
            }
            main {
                padding-bottom: 0 !important;
            }
            #chat-root {
                height: 100%;
                min-height: 0;
            }
            #sidebar {
                position: fixed;
                top: 0;
                bottom: 0;
                left: 0;
                width: 290px;
                max-width: 85vw;
                height: 100%;
                height: 100dvh;
                z-index: 70;
                transform: translateX(-100%);
                box-shadow: 10px 0 30px rgba(0,0,0,.15);
                background: #ffffff;
            }
            #sidebar.open {
                transform: translateX(0);
            }
            #sidebar-backdrop {
                display: block;
            }
            #chat-area {
                width: 100%;
                height: 100%;
                min-height: 0;
            }
            .msg-bubble { max-width: 88%; }
            #chat-toolbar {
                padding: 8px 12px;
                min-height: 48px;
            }
            #input-area {
                padding: 8px 10px;
                padding-bottom: max(10px, env(safe-area-inset-bottom));
            }
        }

        #sidebar-backdrop {
            display: none;
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 65;
            opacity: 0;
            pointer-events: none;
            transition: opacity .25s ease;
        }
        #sidebar-backdrop.show {
            opacity: 1;
            pointer-events: auto;
        }
    </style>

    {{-- ── Main Layout ─────────────────────────────────────────────────────── --}}
    <div id="chat-root">

        {{-- Mobile Backdrop --}}
        <div id="sidebar-backdrop" onclick="toggleSidebar(false)"></div>

        {{-- ────────────── SIDEBAR ──────────────────────────────────────── --}}
        <aside id="sidebar">
            <div id="sidebar-header" class="space-y-2">
                {{-- Mobile Close Header --}}
                <div class="flex items-center justify-between sm:hidden pb-1 border-b border-brand-border/60">
                    <span class="font-display font-bold text-sm text-brand-text flex items-center gap-2">
                        <svg class="w-4 h-4 text-brand-primary" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path>
                        </svg>
                        Riwayat Chat
                    </span>
                    <button type="button" class="p-1 rounded-lg text-brand-text-secondary hover:bg-gray-100 hover:text-brand-text" onclick="toggleSidebar(false)">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                {{-- New chat button --}}
                <button id="new-chat-btn"
                    class="w-full flex items-center justify-center gap-2 px-3 py-2 rounded-xl text-sm font-semibold
                           bg-brand-primary text-white hover:bg-brand-primary/90 transition-colors shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Chat Baru
                </button>
            </div>

            {{-- Session list --}}
            <div id="session-list">
                @forelse($sessions as $sess)
                    <div class="session-item {{ request()->is('ai') ? '' : '' }}"
                         data-session-id="{{ $sess->id }}"
                         data-mode="{{ $sess->mode }}"
                         data-lang="{{ $sess->language_id }}"
                         onclick="loadSession({{ $sess->id }})">
                        <div style="flex:1; min-width:0;">
                            <div class="session-title">{{ $sess->title ?? 'Percakapan Baru' }}</div>
                            <div class="session-meta">
                                {{ $sess->mode }} · {{ $sess->updated_at->diffForHumans() }}
                            </div>
                        </div>
                        <button class="session-delete-btn" title="Hapus"
                                onclick="event.stopPropagation(); deleteSession({{ $sess->id }}, this)">✕</button>
                    </div>
                @empty
                    <p id="empty-sessions-msg" class="text-xs text-center text-brand-text-secondary py-6 px-4">
                        Belum ada percakapan.<br>Mulai chat baru! 😊
                    </p>
                @endforelse
            </div>
        </aside>

        {{-- ────────────── CHAT AREA ────────────────────────────────────── --}}
        <main id="chat-area">

            {{-- Toolbar (shows active session info) --}}
            <div id="chat-toolbar">
                {{-- Mobile sidebar toggle --}}
                <button id="sidebar-toggle" class="sm:hidden flex items-center justify-center w-9 h-9 rounded-xl bg-gray-100 hover:bg-gray-200 text-brand-text transition shrink-0"
                        onclick="toggleSidebar()" title="Buka Riwayat Chat">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7"></path>
                    </svg>
                </button>

                <div id="toolbar-info" class="flex-1 flex items-center gap-2 min-w-0">
                    <span id="toolbar-title" class="font-semibold text-sm text-brand-text truncate">AI Tutor</span>
                    <span id="toolbar-mode-badge" class="mode-badge shrink-0 hidden"></span>
                </div>

                {{-- Language + Mode indicator --}}
                <div id="toolbar-lang" class="text-xs text-brand-text-secondary shrink-0 hidden"></div>
            </div>

            {{-- Messages --}}
            <div id="messages-container">

                {{-- Empty / New session state --}}
                <div id="empty-state">
                    <div class="w-16 h-16 rounded-2xl bg-[#1b3358]/10
                                flex items-center justify-center shadow-sm">
                        <svg class="w-8 h-8 text-[#1b3358]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="font-display text-lg font-bold text-brand-text">Mulai Percakapan</h3>
                        <p class="text-sm text-brand-text-secondary mt-1">Pilih mode & bahasa, lalu kirim pesan pertamamu!</p>
                    </div>

                    {{-- New session quick-form --}}
                    <div id="new-session-panel">
                        <div class="space-y-3">
                            <div>
                                <label class="block text-xs font-semibold text-brand-text-secondary mb-1">Mode Percakapan</label>
                                <select id="mode-select"
                                    class="w-full rounded-xl border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent py-2 px-3">
                                    @foreach(['AI Conversation','Grammar Correction','AI Writing Correction','AI Roleplay'] as $mode)
                                        <option value="{{ $mode }}">{{ $mode }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-brand-text-secondary mb-1">Bahasa Target</label>
                                <select id="lang-select"
                                    class="w-full rounded-xl border-brand-border bg-white text-sm focus:ring-2 focus:ring-brand-primary focus:border-transparent py-2 px-3">
                                    <option value="">Pilih bahasa target</option>
                                    @foreach($languages as $lang)
                                        <option value="{{ $lang->id }}">{{ $lang->flag ?? '' }} {{ $lang->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <button onclick="startNewSession()"
                                class="w-full py-2 px-4 rounded-xl bg-brand-primary text-white text-sm font-semibold
                                       hover:bg-brand-primary/90 transition-colors flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                Mulai Chat
                            </button>
                        </div>
                    </div>
                </div>

            </div>{{-- /messages-container --}}

            {{-- Input area (hidden until session active) --}}
            <div id="input-area" style="display:none;">
                <div id="input-wrap">
                    <textarea id="msg-input" rows="1" placeholder="Tulis pesanmu... (Enter kirim, Shift+Enter baris baru)"
                        oninput="autoResize(this)" onkeydown="handleKey(event)"></textarea>
                    <button id="send-btn" onclick="sendMessage()" title="Kirim">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                        </svg>
                    </button>
                </div>
                <p class="text-xs text-center text-brand-text-secondary mt-1 opacity-60">
                    AI dapat membuat kesalahan. Selalu verifikasi informasi penting.
                </p>
            </div>

        </main>
    </div>{{-- /chat-root --}}

    {{-- ── Delete Confirmation Modal ──────────────────────────────────────── --}}
    <div id="delete-modal-backdrop">
        <div id="delete-modal" role="dialog" aria-modal="true" aria-labelledby="delete-modal-title">
            <div class="modal-icon">
                <svg width="24" height="24" fill="none" stroke="#ef4444" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                </svg>
            </div>
            <h4 id="delete-modal-title">Hapus Percakapan?</h4>
            <p id="delete-modal-desc">
                Percakapan ini akan dihapus permanen dan tidak bisa dikembalikan.
            </p>
            <div class="modal-actions">
                <button class="modal-btn modal-btn-cancel" id="modal-cancel-btn" onclick="closeDeleteModal()">Batal</button>
                <button class="modal-btn modal-btn-delete" id="modal-confirm-btn" onclick="confirmDeleteSession()">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    {{-- ── JavaScript ──────────────────────────────────────────────────────── --}}
    <script>
    // ── Fixed viewport layout: keep header/sidebar/toolbar/input static,
    //    only #messages-container scrolls.
    function initViewportHandling() {
        if (window.visualViewport) {
            window.visualViewport.addEventListener('resize', () => {
                setTimeout(scrollBottom, 60);
            });
            window.visualViewport.addEventListener('scroll', () => {
                setTimeout(scrollBottom, 60);
            });
        }
        window.addEventListener('resize', () => {
            setTimeout(scrollBottom, 60);
        });
    }
    document.addEventListener('DOMContentLoaded', initViewportHandling);

    // ── State ──────────────────────────────────────────────────────────────────
    let activeSessionId       = null;
    let isSending             = false;
    let pendingDeleteId       = null;   // session id waiting for delete confirmation
    let pendingDeleteEl       = null;   // the delete button element

    const CSRF = document.querySelector('meta[name="csrf-token"]')?.content ?? '';

    // ── DOM refs ───────────────────────────────────────────────────────────────
    const msgContainer   = document.getElementById('messages-container');
    const emptyState     = document.getElementById('empty-state');
    const inputArea      = document.getElementById('input-area');
    const msgInput       = document.getElementById('msg-input');
    const sendBtn        = document.getElementById('send-btn');
    const sessionList    = document.getElementById('session-list');
    const toolbarTitle   = document.getElementById('toolbar-title');
    const toolbarBadge   = document.getElementById('toolbar-mode-badge');
    const toolbarLang    = document.getElementById('toolbar-lang');
    const sidebar        = document.getElementById('sidebar');

    // ── Sidebar toggle (mobile) ────────────────────────────────────────────────
    function toggleSidebar(forceOpen = null) {
        const backdrop = document.getElementById('sidebar-backdrop');
        const shouldOpen = forceOpen !== null ? forceOpen : !sidebar.classList.contains('open');
        if (shouldOpen) {
            sidebar.classList.add('open');
            if (backdrop) backdrop.classList.add('show');
        } else {
            sidebar.classList.remove('open');
            if (backdrop) backdrop.classList.remove('show');
        }
    }

    // ── New Session ────────────────────────────────────────────────────────────
    document.getElementById('new-chat-btn').addEventListener('click', () => {
        // Clear chat area and show empty state again
        activeSessionId = null;
        clearMessages();
        showEmptyState(true);
        setToolbar('AI Tutor', '', '');
        inputArea.style.display = 'none';
        highlightActiveSession(null);
        toggleSidebar(false);
    });

    async function startNewSession() {
        const mode   = document.getElementById('mode-select').value;
        const langId = document.getElementById('lang-select').value;

        const btn = document.querySelector('#new-session-panel button');
        btn.disabled = true;
        btn.textContent = 'Memulai...';

        try {
            const res  = await apiFetch('/ai/sessions', 'POST', { mode, language_id: langId || null });
            const data = await res.json();
            if (!res.ok) throw new Error(data.error ?? 'Gagal membuat sesi.');

            const sess = data.session;
            activeSessionId = sess.id;

            addSessionToSidebar(sess);
            showEmptyState(false);
            setToolbar(sess.title, sess.mode, '');
            inputArea.style.display = '';
            msgInput.focus();
        } catch (err) {
            alert('Error: ' + err.message);
        } finally {
            btn.disabled = false;
            btn.innerHTML = `<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
            </svg> Mulai Chat`;
        }
    }

    // ── Load existing session ──────────────────────────────────────────────────
    async function loadSession(sessionId) {
        if (activeSessionId === sessionId) {
            toggleSidebar(false);
            return;
        }

        try {
            const res  = await apiFetch(`/ai/sessions/${sessionId}`, 'GET');
            const data = await res.json();
            if (!res.ok) throw new Error(data.error ?? 'Gagal memuat percakapan.');

            activeSessionId = sessionId;
            clearMessages();
            showEmptyState(false);
            highlightActiveSession(sessionId);
            setToolbar(data.session.title, data.session.mode, '');

            data.messages.forEach(m => appendBubble(m.role, m.content, false));
            scrollBottom();

            inputArea.style.display = '';
            msgInput.focus();
            toggleSidebar(false);
        } catch (err) {
            alert('Error: ' + err.message);
        }
    }

    // ── Send message ───────────────────────────────────────────────────────────
    async function sendMessage() {
        if (!activeSessionId || isSending) return;

        const text = msgInput.value.trim();
        if (!text) return;

        isSending = true;
        sendBtn.disabled = true;
        msgInput.value = '';
        autoResize(msgInput);

        // Show user bubble
        appendBubble('user', text);

        // Show typing indicator
        const typingId = showTyping();

        try {
            const res = await apiFetch(`/ai/sessions/${activeSessionId}/message`, 'POST', { message: text });

            removeTyping(typingId);

            if (!res.ok) {
                const errMsg = await parseErrorMessage(res);
                throw new Error(errMsg);
            }

            const data = await res.json();
            appendBubble('assistant', data.message.content);

            // Update session title in sidebar if it changed
            if (data.session_title) {
                updateSessionTitle(activeSessionId, data.session_title);
                setToolbar(data.session_title, null, null);
            }

            // Move session to top of list
            bumpSessionToTop(activeSessionId);
        } catch (err) {
            removeTyping(typingId);
            appendBubble('assistant', '⚠️ ' + err.message);
        } finally {
            isSending = false;
            sendBtn.disabled = false;
            msgInput.focus();
        }
    }

    function handleKey(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    }

    // ── Delete session (with custom modal) ────────────────────────────────────
    function deleteSession(sessionId, btnEl) {
        // Store pending info
        pendingDeleteId = sessionId;
        pendingDeleteEl = btnEl;

        // Populate modal with session title
        const item      = btnEl.closest('.session-item');
        const titleText = item?.querySelector('.session-title')?.textContent ?? 'percakapan ini';
        document.getElementById('delete-modal-desc').innerHTML =
            `Percakapan <strong>&ldquo;${escHtml(titleText)}&rdquo;</strong> akan dihapus permanen dan tidak bisa dikembalikan.`;

        openDeleteModal();
    }

    function openDeleteModal() {
        document.getElementById('delete-modal-backdrop').classList.add('show');
        document.getElementById('modal-cancel-btn').focus();
    }

    function closeDeleteModal() {
        document.getElementById('delete-modal-backdrop').classList.remove('show');
        pendingDeleteId = null;
        pendingDeleteEl = null;
    }

    async function confirmDeleteSession() {
        if (!pendingDeleteId) return;

        const confirmBtn = document.getElementById('modal-confirm-btn');
        confirmBtn.disabled = true;
        confirmBtn.textContent = 'Menghapus...';

        try {
            const res = await apiFetch(`/ai/sessions/${pendingDeleteId}`, 'DELETE');
            if (!res.ok) throw new Error('Gagal menghapus percakapan.');

            const item = pendingDeleteEl?.closest('.session-item');
            item?.remove();

            if (activeSessionId === pendingDeleteId) {
                activeSessionId = null;
                clearMessages();
                showEmptyState(true);
                setToolbar('AI Tutor', '', '');
                inputArea.style.display = 'none';
            }

            // Show empty message if no sessions left
            if (!sessionList.querySelector('.session-item')) {
                const p = document.createElement('p');
                p.id = 'empty-sessions-msg';
                p.className = 'text-xs text-center text-brand-text-secondary py-6 px-4';
                p.innerHTML = 'Belum ada percakapan.<br>Mulai chat baru! 😊';
                sessionList.appendChild(p);
            }

            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Hapus';
            closeDeleteModal();
        } catch (err) {
            confirmBtn.disabled = false;
            confirmBtn.textContent = 'Hapus';
            // Show inline error in modal
            document.getElementById('delete-modal-desc').innerHTML =
                `<span style="color:#ef4444">⚠️ ${escHtml(err.message)}</span>`;
        }
    }

    // Close modal when clicking backdrop
    document.getElementById('delete-modal-backdrop').addEventListener('click', function(e) {
        if (e.target === this) closeDeleteModal();
    });

    // ESC key closes modal
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeDeleteModal();
    });

    // ── UI Helpers ─────────────────────────────────────────────────────────────
    function appendBubble(role, content, animate = true) {
        const row = document.createElement('div');
        row.className = `msg-row ${role}`;
        if (!animate) row.style.animation = 'none';

        const avatar = document.createElement('div');
        avatar.className = 'msg-avatar';
        avatar.innerHTML = role === 'user'
            ? '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>'
            : '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>';

        const bubble = document.createElement('div');
        bubble.className = 'msg-bubble';

        const pre = document.createElement('pre');
        pre.textContent = content;
        bubble.appendChild(pre);

        // Copy button for AI bubbles
        if (role === 'assistant') {
            const copyBtn = document.createElement('button');
            copyBtn.className = 'copy-btn';
            copyBtn.textContent = 'Salin';
            copyBtn.onclick = () => {
                navigator.clipboard.writeText(content).then(() => {
                    copyBtn.textContent = '✓ Disalin';
                    setTimeout(() => { copyBtn.textContent = 'Salin'; }, 2000);
                });
            };
            bubble.appendChild(copyBtn);
        }

        row.appendChild(avatar);
        row.appendChild(bubble);
        msgContainer.appendChild(row);
        scrollBottom();
    }

    function showTyping() {
        const row = document.createElement('div');
        row.className = 'msg-row assistant';
        const id = 'typing-' + Date.now();
        row.id = id;

        const avatar = document.createElement('div');
        avatar.className = 'msg-avatar';
        avatar.innerHTML = '<svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path></svg>';

        const ind = document.createElement('div');
        ind.className = 'typing-indicator';
        ind.innerHTML = '<div class="typing-dot"></div><div class="typing-dot"></div><div class="typing-dot"></div>';

        row.appendChild(avatar);
        row.appendChild(ind);
        msgContainer.appendChild(row);
        scrollBottom();
        return id;
    }

    function removeTyping(id) {
        document.getElementById(id)?.remove();
    }

    function scrollBottom() {
        msgContainer.scrollTop = msgContainer.scrollHeight;
    }

    function showEmptyState(show) {
        emptyState.style.display = show ? '' : 'none';
    }

    function clearMessages() {
        // Remove all msg-rows, keep empty-state
        msgContainer.querySelectorAll('.msg-row').forEach(el => el.remove());
    }

    function setToolbar(title, mode, lang) {
        if (title !== null) toolbarTitle.textContent = title || 'AI Tutor';
        if (mode !== null) {
            if (mode) {
                toolbarBadge.textContent = mode;
                toolbarBadge.classList.remove('hidden');
            } else {
                toolbarBadge.classList.add('hidden');
            }
        }
        if (lang !== null) {
            if (lang) {
                toolbarLang.textContent = lang;
                toolbarLang.classList.remove('hidden');
            } else {
                toolbarLang.classList.add('hidden');
            }
        }
    }

    function highlightActiveSession(sessionId) {
        sessionList.querySelectorAll('.session-item').forEach(el => {
            el.classList.toggle('active', parseInt(el.dataset.sessionId) === sessionId);
        });
    }

    function addSessionToSidebar(sess) {
        // Remove empty message
        document.getElementById('empty-sessions-msg')?.remove();

        const item = document.createElement('div');
        item.className = 'session-item active';
        item.dataset.sessionId = sess.id;
        item.onclick = () => loadSession(sess.id);
        item.innerHTML = `
            <div style="flex:1;min-width:0;">
                <div class="session-title">${escHtml(sess.title ?? 'Percakapan Baru')}</div>
                <div class="session-meta">${escHtml(sess.mode)} · baru saja</div>
            </div>
            <button class="session-delete-btn" title="Hapus"
                    onclick="event.stopPropagation(); deleteSession(${sess.id}, this)">✕</button>`;

        sessionList.prepend(item);
        highlightActiveSession(sess.id);
    }

    function updateSessionTitle(sessionId, newTitle) {
        const item = sessionList.querySelector(`[data-session-id="${sessionId}"]`);
        if (item) {
            const titleEl = item.querySelector('.session-title');
            if (titleEl) titleEl.textContent = newTitle;
        }
    }

    function bumpSessionToTop(sessionId) {
        const item = sessionList.querySelector(`[data-session-id="${sessionId}"]`);
        if (item) sessionList.prepend(item);
    }

    // ── Auto-resize textarea ───────────────────────────────────────────────────
    function autoResize(el) {
        el.style.height = 'auto';
        el.style.height = Math.min(el.scrollHeight, 130) + 'px';
    }

    // ── API helper ─────────────────────────────────────────────────────────────
    async function apiFetch(url, method = 'GET', body = null) {
        const opts = {
            method,
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': CSRF,
                'Accept': 'application/json',
            },
        };
        if (body) opts.body = JSON.stringify(body);
        return fetch(url, opts);
    }

    /**
     * Parse an error message from a failed Laravel JSON response.
     * Handles: { error }, { message }, { errors: { field: [msg] } }
     */
    async function parseErrorMessage(res) {
        try {
            const data = await res.clone().json();
            if (data.error)   return data.error;
            if (data.message) return data.message;
            const firstErrors = Object.values(data.errors ?? {});
            if (firstErrors.length) return firstErrors[0][0];
        } catch (_) { /* non-JSON response */ }
        return `Server error (${res.status})`;
    }

    function escHtml(str) {
        const d = document.createElement('div');
        d.textContent = str;
        return d.innerHTML;
    }
    </script>
</x-app-layout>