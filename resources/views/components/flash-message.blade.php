@php
    $tipePesan = session('success') ? 'success' : (session('warning') ? 'warning' : 'error');
    $pesanTeks = session('success') ?? session('warning') ?? session('error');
@endphp

@if ($pesanTeks)
    <template x-teleport="body">
        <div
            x-data="{
                show: false,
                init() {
                    requestAnimationFrame(() => {
                        this.show = true;
                        this.$nextTick(() => this.$refs.okButton?.focus());
                    });
                },
                close() {
                    this.show = false;
                }
            }"
            x-cloak
            x-show="show"
            x-on:keydown.escape.window="close()"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            class="fixed inset-0 z-[95] flex items-center justify-center p-4"
            role="{{ $tipePesan === 'error' ? 'alertdialog' : 'dialog' }}"
            aria-modal="true"
            aria-labelledby="flash-modal-title"
        >
            {{-- Backdrop --}}
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-sm" x-on:click="close()"></div>

            {{-- Modal Card --}}
            <div
                x-show="show"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-90 translate-y-2"
                x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                x-transition:leave="transition ease-in duration-150"
                x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                x-transition:leave-end="opacity-0 scale-95 translate-y-2"
                class="relative w-full max-w-sm rounded-3xl border border-slate-200/80 bg-white p-6 text-center shadow-2xl shadow-slate-950/25 sm:p-7"
            >
                {{-- Tombol Tutup Pojok Kanan --}}
                <button
                    type="button"
                    class="absolute top-4 right-4 grid h-8 w-8 place-items-center rounded-xl text-slate-400 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none"
                    x-on:click="close()"
                    aria-label="Tutup popup"
                >
                    <x-icon name="close" class="h-4 w-4" />
                </button>

                {{-- Animasi Ikon Tengah --}}
                <div class="mx-auto flex h-20 w-20 items-center justify-center">
                    @if ($tipePesan === 'success')
                        <div class="siap-swal-icon-wrap relative flex h-20 w-20 items-center justify-center rounded-full bg-emerald-50 ring-8 ring-emerald-50/70">
                            <svg class="h-16 w-16" viewBox="0 0 52 52" fill="none" aria-hidden="true">
                                <circle
                                    class="siap-swal-circle stroke-emerald-500"
                                    cx="26"
                                    cy="26"
                                    r="24"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />
                                <path
                                    class="siap-swal-check stroke-emerald-600"
                                    d="M15 27.2L22.2 34.4L37.5 18.5"
                                    stroke-width="3.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                />
                            </svg>
                        </div>
                    @elseif ($tipePesan === 'warning')
                        <div class="siap-swal-icon-wrap relative flex h-20 w-20 items-center justify-center rounded-full bg-amber-50 ring-8 ring-amber-50/70">
                            <svg class="h-16 w-16" viewBox="0 0 52 52" fill="none" aria-hidden="true">
                                <circle
                                    class="siap-swal-circle stroke-amber-500"
                                    cx="26"
                                    cy="26"
                                    r="24"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />
                                <path
                                    class="siap-swal-check stroke-amber-600"
                                    d="M26 16V29M26 35.5V36"
                                    stroke-width="3.8"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>
                    @else
                        <div class="siap-swal-icon-wrap relative flex h-20 w-20 items-center justify-center rounded-full bg-rose-50 ring-8 ring-rose-50/70">
                            <svg class="h-16 w-16" viewBox="0 0 52 52" fill="none" aria-hidden="true">
                                <circle
                                    class="siap-swal-circle stroke-rose-500"
                                    cx="26"
                                    cy="26"
                                    r="24"
                                    stroke-width="3"
                                    stroke-linecap="round"
                                />
                                <path
                                    class="siap-swal-cross-1 stroke-rose-600"
                                    d="M18 18L34 34"
                                    stroke-width="3.5"
                                    stroke-linecap="round"
                                />
                                <path
                                    class="siap-swal-cross-2 stroke-rose-600"
                                    d="M34 18L18 34"
                                    stroke-width="3.5"
                                    stroke-linecap="round"
                                />
                            </svg>
                        </div>
                    @endif
                </div>

                {{-- Judul & Pesan --}}
                <h2 id="flash-modal-title" class="mt-4 text-lg font-extrabold tracking-tight text-slate-900">
                    {{ match ($tipePesan) {
                        'success' => 'Berhasil!',
                        'warning' => 'Perhatian',
                        default => 'Terjadi Kesalahan',
                    } }}
                </h2>

                <p class="mt-2 text-sm leading-6 text-slate-600">
                    {{ $pesanTeks }}
                </p>

                {{-- Tombol Aksi --}}
                <div class="mt-6">
                    <button
                        type="button"
                        x-ref="okButton"
                        x-on:click="close()"
                        @class([
                            'inline-flex w-full items-center justify-center rounded-xl px-5 py-2.5 text-sm font-bold text-white shadow-sm transition focus:outline-none focus:ring-4',
                            'bg-emerald-600 hover:bg-emerald-700 shadow-emerald-600/25 focus:ring-emerald-500/25' => $tipePesan === 'success',
                            'bg-amber-600 hover:bg-amber-700 shadow-amber-600/25 focus:ring-amber-500/25' => $tipePesan === 'warning',
                            'bg-rose-600 hover:bg-rose-700 shadow-rose-600/25 focus:ring-rose-500/25' => $tipePesan === 'error',
                        ])
                    >
                        Oke, Mengerti
                    </button>
                </div>
            </div>
        </div>
    </template>
@endif
