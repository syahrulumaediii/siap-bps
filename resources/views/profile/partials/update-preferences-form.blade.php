<form method="POST" action="{{ route('profile.update') }}" class="p-5 sm:p-6 space-y-6">
    @csrf
    @method('PATCH')
    <input type="hidden" name="update_preferences" value="1">

    {{-- Ringkasan Kontak Aktif --}}
    <div class="grid gap-3 sm:grid-cols-2">
        <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3.5 py-2.5">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-slate-500 shadow-sm ring-1 ring-slate-200/70">
                <x-icon name="mail" class="h-4 w-4" />
            </span>
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Email Aktif</p>
                <p class="truncate text-xs font-semibold text-slate-700">{{ $user->email ?: 'Belum diisi' }}</p>
            </div>
        </div>
        <div class="flex items-center gap-3 rounded-xl border border-slate-200/80 bg-slate-50/70 px-3.5 py-2.5">
            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-lg bg-white text-slate-500 shadow-sm ring-1 ring-slate-200/70">
                <x-icon name="send" class="h-4 w-4" />
            </span>
            <div class="min-w-0">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">WhatsApp Aktif</p>
                <p class="truncate text-xs font-semibold text-slate-700">{{ $user->no_whatsapp ?: 'Belum diisi' }}</p>
            </div>
        </div>
    </div>

    <p class="-mt-3 text-[11px] text-slate-400">
        Ubah alamat email atau nomor WhatsApp melalui bagian <a href="#informasi-pribadi" class="font-semibold text-brand-600 hover:text-brand-700">Informasi Pribadi</a> di atas.
    </p>

    {{-- Saluran Notifikasi --}}
    <div class="border-t border-slate-100 pt-5 space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Saluran Notifikasi Aktif</h3>

        <div class="space-y-3">
            <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-3 hover:bg-slate-50/75 cursor-pointer">
                <input
                    type="checkbox"
                    name="internal_enabled"
                    value="1"
                    @checked(old('internal_enabled', $preferensi?->internal_enabled ?? true))
                    class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <div class="text-xs">
                    <span class="font-bold text-slate-800">Notifikasi Internal Aplikasi</span>
                    <p class="text-slate-500 text-[11px]">Tampilkan lencana dan daftar notifikasi pada bilah atas SIAP-BPS.</p>
                </div>
            </label>

            <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-3 hover:bg-slate-50/75 cursor-pointer">
                <input
                    type="checkbox"
                    name="email_enabled"
                    value="1"
                    @checked(old('email_enabled', $preferensi?->email_enabled ?? false))
                    class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <div class="text-xs">
                    <span class="font-bold text-slate-800">Notifikasi Email</span>
                    <p class="text-slate-500 text-[11px]">Kirimkan ringkasan status dan tautan dokumen ke alamat email Anda.</p>
                </div>
            </label>

            <label class="flex items-start gap-3 rounded-xl border border-slate-200 p-3 hover:bg-slate-50/75 cursor-pointer">
                <input
                    type="checkbox"
                    name="whatsapp_enabled"
                    value="1"
                    @checked(old('whatsapp_enabled', $preferensi?->whatsapp_enabled ?? false))
                    class="mt-0.5 rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <div class="text-xs">
                    <span class="font-bold text-slate-800">Notifikasi WhatsApp</span>
                    <p class="text-slate-500 text-[11px]">Kirimkan pesan otomatis ke nomor WhatsApp saat ada pembaruan dokumen.</p>
                </div>
            </label>
        </div>
    </div>

    {{-- Kategori Notifikasi --}}
    <div class="border-t border-slate-100 pt-5 space-y-4">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-400">Pemberitahuan Modul</h3>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs">
            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer">
                <input
                    type="checkbox"
                    name="agenda_enabled"
                    value="1"
                    @checked(old('agenda_enabled', $preferensi?->agenda_enabled ?? true))
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <span class="text-slate-700">Agenda &amp; Kegiatan</span>
            </label>

            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer">
                <input
                    type="checkbox"
                    name="cuti_enabled"
                    value="1"
                    @checked(old('cuti_enabled', $preferensi?->cuti_enabled ?? true))
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <span class="text-slate-700">Cuti Pegawai</span>
            </label>

            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer">
                <input
                    type="checkbox"
                    name="sppd_enabled"
                    value="1"
                    @checked(old('sppd_enabled', $preferensi?->sppd_enabled ?? true))
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <span class="text-slate-700">SPPD &amp; Biaya Perjalanan</span>
            </label>

            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer">
                <input
                    type="checkbox"
                    name="spj_enabled"
                    value="1"
                    @checked(old('spj_enabled', $preferensi?->spj_enabled ?? true))
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <span class="text-slate-700">Tracking SPJ &amp; Pencairan</span>
            </label>

            <label class="flex items-center gap-2.5 p-2 rounded-lg border border-slate-100 hover:bg-slate-50 cursor-pointer sm:col-span-2">
                <input
                    type="checkbox"
                    name="surat_enabled"
                    value="1"
                    @checked(old('surat_enabled', $preferensi?->surat_enabled ?? true))
                    class="rounded border-slate-300 text-brand-600 focus:ring-brand-500"
                />
                <span class="text-slate-700">Surat Masuk &amp; Lembar Disposisi</span>
            </label>
        </div>
    </div>

    <div class="flex items-center justify-end gap-3 border-t border-slate-100 pt-5">
        <button type="submit" class="siap-btn-primary">
            <x-icon name="check" class="h-4 w-4" />
            Simpan Preferensi Notifikasi
        </button>
    </div>
</form>
