@php
    $data = [
        'sessions' => $sessions->map(fn ($session) => [
            'id' => $session->id,
            'title' => $session->title ?? 'Percakapan baru',
            'mode' => $session->mode,
            'code' => $session->language?->code,
            'time' => $session->updated_at->diffForHumans(),
        ]),
        'languages' => $languages->mapWithKeys(fn ($item) => [$item->code => [
            'id' => $item->id,
            'name' => $item->label,
            'character' => config("sprechly.languages.{$item->code}.character", 'Tutor'),
            'speech' => config("sprechly.languages.{$item->code}.speech", $item->code),
        ]]),
        'modes' => config('sprechly.modes'),
        'oldModes' => config('sprechly.old_modes'),
        'code' => $language->code,
        'draft' => Str::limit((string) request('pesan'), 500, ''),
    ];
@endphp

<x-app-layout>
    <x-slot name="title">Chat AI</x-slot>

    <div class="chat" x-data="chat(@js($data))">
        {{-- ========== Riwayat percakapan ========== --}}
        <div class="fixed inset-0 z-[55] bg-navy-dark/60 md:hidden" x-show="historyOpen" x-cloak x-transition.opacity @click="historyOpen = false"></div>
        <aside class="chat-history" :class="historyOpen && 'is-open'" aria-label="Riwayat chat">
            <button type="button" class="btn-primary btn-sm w-full" @click="newChat()"><x-icon name="plus" /> Chat baru</button>

            <ul class="-mx-2 mt-4 flex-1 space-y-1 overflow-y-auto px-2">
                <template x-for="session in sessions" :key="session.id">
                    <li class="group flex items-center rounded-2xl" :class="session.id === sessionId ? 'bg-navy-tint' : 'hover:bg-slate-100'">
                        <button type="button" class="min-w-0 flex-1 px-3 py-2.5 text-left" @click="open(session)" :aria-current="session.id === sessionId">
                            <span class="block truncate text-sm font-semibold text-slate-900" x-text="session.title"></span>
                            <span class="block truncate text-xs text-slate-600"><span x-text="modeName(session.mode)"></span>, <span x-text="session.time"></span></span>
                        </button>
                        <button type="button" class="flex h-11 w-10 shrink-0 items-center justify-center rounded-full text-slate-500 hover:text-danger focus-visible:opacity-100 md:opacity-0 md:group-hover:opacity-100"
                                :aria-label="'Hapus percakapan ' + session.title" @click="deleting = session; $dispatch('open-modal', 'delete-chat')"><x-icon name="trash" class="h-4 w-4" /></button>
                    </li>
                </template>
                <li class="px-3 py-4 text-sm text-slate-600" x-show="! sessions.length">Belum ada percakapan. Kirim pesan pertamamu, nanti tersimpan di sini.</li>
            </ul>
        </aside>

        <section class="flex min-h-0 min-w-0 flex-col bg-white" aria-label="Percakapan">
            <header class="flex items-center gap-3 border-b border-slate-200 px-4 py-2.5 sm:px-6">
                <button type="button" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-slate-100 text-navy md:hidden" @click="historyOpen = true" aria-label="Buka riwayat chat"><x-icon name="menu" /></button>
                @foreach ($languages as $item)
                    <x-avatar :code="$item->code" class="h-11 w-11" x-show="code === '{{ $item->code }}'" :style="$item->is($language) ? '' : 'display: none'" />
                @endforeach
                <div class="min-w-0">
                    <h1 class="truncate font-bold leading-tight" x-text="language.character + ', tutor bahasa ' + language.name">Tutor AI</h1>
                    <p class="truncate text-sm text-slate-600" x-text="modeName(mode)"></p>
                </div>
            </header>

            <div class="min-h-0 flex-1 overflow-y-auto px-4 py-6 sm:px-6" x-ref="messages">
                {{-- ========== Sebelum mulai: pilih cara latihan dan bahasa ========== --}}
                <div class="mx-auto max-w-3xl" x-show="! sessionId && ! messages.length">
                    <h2 class="text-2xl font-extrabold tracking-tight sm:text-3xl">Mau latihan apa hari ini?</h2>
                    <div class="mt-5 grid gap-3 sm:grid-cols-3" role="group" aria-label="Cara latihan">
                        @foreach (config('sprechly.modes') as $key => $item)
                            <button type="button" class="choice !items-start sm:flex-col sm:p-5" @click="mode = '{{ $key }}'" :aria-pressed="mode === '{{ $key }}'">
                                <x-icon :name="$item['icon']" class="h-7 w-7 text-navy" />
                                <span>
                                    <strong class="block font-bold text-slate-900">{{ $item['name'] }}</strong>
                                    <span class="mt-0.5 block text-sm font-normal text-slate-600">{{ $item['text'] }}</span>
                                </span>
                            </button>
                        @endforeach
                    </div>

                    <div class="mt-7 grid max-w-lg grid-cols-5 gap-1.5" role="group" aria-label="Bahasa">
                        @foreach ($languages as $item)
                            <button type="button" class="pick" @click="code = '{{ $item->code }}'" :aria-current="code === '{{ $item->code }}' ? 'true' : null">
                                <x-avatar :code="$item->code" class="h-14 w-14 sm:h-16 sm:w-16" />
                                <span>{{ $item->label }}</span>
                            </button>
                        @endforeach
                    </div>
                </div>

                {{-- ========== Isi percakapan ========== --}}
                <ol class="mx-auto max-w-3xl space-y-4" aria-live="polite">
                    <template x-for="(message, index) in messages" :key="index">
                        <li :class="message.role === 'user' ? 'flex justify-end' : 'flex flex-col items-start'">
                            <div class="max-w-[88%] whitespace-pre-line break-words rounded-3xl px-5 py-3 leading-relaxed sm:max-w-[78%]"
                                 :class="{ user: 'rounded-br-md bg-navy text-white', assistant: 'rounded-bl-md bg-slate-100 text-slate-800', error: 'rounded-bl-md bg-danger-tint text-danger' }[message.role]"
                                 x-html="format(message.content)"></div>
                            <button type="button" class="mt-1 inline-flex min-h-[36px] items-center gap-1.5 px-2 text-xs font-semibold text-slate-600 hover:text-navy" x-show="message.role === 'assistant'" @click="copy(index)">
                                <x-icon name="copy" class="h-4 w-4" /> <span x-text="copied === index ? 'Tersalin' : 'Salin'"></span>
                            </button>
                        </li>
                    </template>
                    <li x-show="sending" x-cloak class="typing" aria-label="Tutor sedang menulis"><span></span><span></span><span></span></li>
                </ol>
            </div>

            {{-- ========== Kolom pesan ========== --}}
            <form class="border-t border-slate-200 px-4 py-3 sm:px-6" @submit.prevent="send()">
                <div class="mx-auto max-w-3xl">
                    <p class="mb-2.5 rounded-2xl bg-gold-tint px-4 py-2.5 text-sm font-medium text-navy" role="status" x-show="notice" x-text="notice" x-cloak></p>
                    <div class="flex items-end gap-2">
                        <label for="message" class="sr-only">Pesan</label>
                        <textarea id="message" rows="1" maxlength="4000" class="input-pill flex-1 resize-none leading-snug" x-ref="input" x-model="draft" :placeholder="placeholder"
                                  @input="resize()" @keydown.enter="if (! $event.shiftKey && ! $event.isComposing) { $event.preventDefault(); send() }"></textarea>
                        <button type="button" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full transition-colors" :class="listening ? 'bg-gold text-navy' : 'bg-navy-tint text-navy hover:bg-gold'"
                                @click="toggleMic()" :aria-pressed="listening" :aria-label="listening ? 'Selesai bicara' : 'Bicara lewat mic'">
                            <x-icon name="mic" class="h-6 w-6" x-show="! listening" /><x-icon name="stop" class="h-6 w-6" x-show="listening" x-cloak />
                        </button>
                        <button class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full bg-navy text-white transition-colors hover:bg-navy-dark disabled:bg-slate-300" :disabled="sending || ! draft.trim()" aria-label="Kirim pesan">
                            <x-icon name="send" class="h-6 w-6" />
                        </button>
                    </div>
                    <p class="mt-2 text-center text-xs text-slate-600">AI bisa salah, jadi periksa lagi hal yang penting. Jangan tulis data pribadi di sini.</p>
                </div>
            </form>
        </section>

        <x-modal name="delete-chat" max-width="sm">
            <div class="p-6 text-center">
                <h2 class="text-xl font-extrabold tracking-tight">Hapus percakapan ini?</h2>
                <p class="mt-2 text-slate-600">“<span x-text="deleting?.title"></span>” akan hilang dan tidak bisa dikembalikan.</p>
                <div class="mt-6 grid grid-cols-2 gap-3">
                    <button type="button" class="btn-secondary" @click="$dispatch('close-modal', 'delete-chat')">Batal</button>
                    <button type="button" class="btn-danger" @click="remove()">Hapus</button>
                </div>
            </div>
        </x-modal>
    </div>
</x-app-layout>
