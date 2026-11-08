<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Buat SPPD Baru"
            description="Buat Surat Perintah Perjalanan Dinas berdasarkan agenda kegiatan BPS Kabupaten Cirebon."
            eyebrow="Perjalanan Dinas / SPPD / Baru"
        >
            <x-slot name="actions">
                <a href="{{ route('sppd.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        @php
            $agendaAwal = $agendaTerpilih;
            $userAwal = $agendaAwal ? $agendaAwal->user : auth()->user();
            $tujuanAwal = $agendaAwal
                ? ($agendaAwal->kecamatan ? $agendaAwal->kecamatan->nama.', Kabupaten Cirebon' : ($agendaAwal->tujuan_lain ?: ''))
                : '';
            $maksudAwal = $agendaAwal
                ? ($agendaAwal->kegiatan ? $agendaAwal->kegiatan->nama.' — ' : '').($agendaAwal->keterangan ?: '')
                : '';
            $berangkatAwal = $agendaAwal ? $agendaAwal->tanggal_mulai->format('Y-m-d') : date('Y-m-d');
            $kembaliAwal = $agendaAwal ? $agendaAwal->tanggal_selesai->format('Y-m-d') : date('Y-m-d');
            $suratTugasAwal = $agendaAwal ? $agendaAwal->no_surat_tugas : '';

            $daftarAgendaJson = $daftarAgenda->map(function ($ag) {
                return [
                    'id' => $ag->id,
                    'user_id' => $ag->user_id,
                    'user_name' => $ag->user?->name,
                    'no_surat_tugas' => $ag->no_surat_tugas ?: '',
                    'tujuan' => $ag->kecamatan ? $ag->kecamatan->nama.', Kabupaten Cirebon' : ($ag->tujuan_lain ?: ''),
                    'nilai_transport' => (float) ($ag->kecamatan?->nilai_transport ?? 0),
                    'tanggal_mulai' => $ag->tanggal_mulai->format('Y-m-d'),
                    'tanggal_selesai' => $ag->tanggal_selesai->format('Y-m-d'),
                    'maksud' => ($ag->kegiatan ? $ag->kegiatan->nama.' — ' : '').($ag->keterangan ?: ''),
                ];
            })->values();

            $defaultTransportTarif = (float) ($agendaAwal?->kecamatan?->nilai_transport ?? 0);
            $biayaAwal = old('biaya', [
                ['jenis_biaya' => 'Transport', 'volume' => 1, 'satuan' => 'PP', 'tarif' => $defaultTransportTarif, 'keterangan' => $defaultTransportTarif > 0 ? 'Standar Biaya Transport PP' : ''],
                ['jenis_biaya' => 'Uang Harian', 'volume' => 1, 'satuan' => 'OH', 'tarif' => 0, 'keterangan' => ''],
            ]);
        @endphp

        <form
            method="POST"
            action="{{ route('sppd.store') }}"
            x-data="sppdForm({
                agendaList: {{ json_encode($daftarAgendaJson) }},
                agendaId: '{{ old('agenda_id', $agendaAwal?->id ?? '') }}',
                kotaAsal: '{{ old('kota_asal', 'Sumber, Cirebon') }}',
                kotaTujuan: '{{ old('kota_tujuan', $tujuanAwal) }}',
                tanggalBerangkat: '{{ old('tanggal_berangkat', $berangkatAwal) }}',
                tanggalKembali: '{{ old('tanggal_kembali', $kembaliAwal) }}',
                noSuratTugas: '{{ old('nomor_surat_tugas', $suratTugasAwal) }}',
                maksud: '{{ old('maksud_perjalanan', $maksudAwal) }}',
                userId: '{{ old('user_id', $userAwal->id) }}',
                biaya: {{ json_encode($biayaAwal) }}
            })"
            class="space-y-6"
        >
            @csrf

            {{-- Bagian Dasar Penugasan & Identitas --}}
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Dasar Agenda &amp; Identitas Perjalanan</h2>
                        <p class="mt-1 text-xs text-slate-500">Pilih agenda kegiatan yang menjadi dasar penerbitan SPPD.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
                    <div class="md:col-span-2">
                        <x-input-label for="agenda_id" value="Dasar Agenda Kegiatan *" />
                        @if ($agendaAwal)
                            <input type="hidden" name="agenda_id" value="{{ $agendaAwal->id }}">
                            <div class="mt-2 rounded-2xl border border-brand-200 bg-brand-50/50 p-4">
                                <p class="text-sm font-bold text-brand-950">{{ $agendaAwal->kegiatan?->nama }}</p>
                                <p class="mt-1 text-xs text-brand-800">
                                    Pegawai: <span class="font-semibold">{{ $agendaAwal->user?->name }}</span> ({{ $agendaAwal->user?->nip }}) &middot;
                                    Jadwal: {{ $agendaAwal->tanggalLabel() }} ({{ $agendaAwal->durasiHari() }} hari)
                                </p>
                            </div>
                        @else
                            <x-select-input
                                id="agenda_id"
                                name="agenda_id"
                                class="mt-2"
                                x-model="agendaId"
                                x-on:change="onAgendaChange()"
                                required
                            >
                                <option value="">-- Pilih Agenda Kegiatan --</option>
                                @foreach ($daftarAgenda as $ag)
                                    <option value="{{ $ag->id }}">
                                        {{ $ag->tanggalLabel() }} - {{ $ag->kegiatan?->nama }} ({{ $ag->user?->name }})
                                    </option>
                                @endforeach
                            </x-select-input>
                            <p class="mt-1.5 text-[11px] text-slate-400">Hanya menampilkan agenda yang belum memiliki dokumen SPPD.</p>
                        @endif
                        <x-input-error :messages="$errors->get('agenda_id')" />
                    </div>

                    <div>
                        <x-input-label for="user_id" value="Pegawai Pelaksana *" />
                        @if (auth()->user()->isAdmin() || auth()->user()->hasPermission('sppd.view-all'))
                            <x-select-input id="user_id" name="user_id" class="mt-2" x-model="userId" required>
                                @foreach ($daftarPegawai as $pegawai)
                                    <option value="{{ $pegawai->id }}">{{ $pegawai->name }} ({{ $pegawai->nip }})</option>
                                @endforeach
                            </x-select-input>
                        @else
                            <input type="hidden" name="user_id" value="{{ $userAwal->id }}">
                            <x-text-input class="mt-2 bg-slate-50 text-slate-700" :value="$userAwal->name.' ('.$userAwal->nip.')'" disabled />
                        @endif
                        <x-input-error :messages="$errors->get('user_id')" />
                    </div>

                    <div>
                        <x-input-label for="pejabat_pemberi_tugas_id" value="Pejabat Pemberi Tugas" />
                        <x-select-input id="pejabat_pemberi_tugas_id" name="pejabat_pemberi_tugas_id" class="mt-2">
                            <option value="">Kepala Kantor (Standar BPS)</option>
                            @foreach ($daftarPejabat as $pejabat)
                                <option value="{{ $pejabat->id }}" @selected((string) old('pejabat_pemberi_tugas_id') === (string) $pejabat->id)>
                                    {{ $pejabat->name }} - {{ $pejabat->jabatan ?: 'Pejabat' }}
                                </option>
                            @endforeach
                        </x-select-input>
                        <x-input-error :messages="$errors->get('pejabat_pemberi_tugas_id')" />
                    </div>

                    <div>
                        <x-input-label for="nomor_sppd" value="Nomor SPPD (Manual)" />
                        <x-text-input
                            id="nomor_sppd"
                            name="nomor_sppd"
                            type="text"
                            class="mt-2 font-mono"
                            placeholder="Contoh: 001/SPPD/3209/2026 (kosongkan jika draft)"
                            :value="old('nomor_sppd')"
                        />
                        <p class="mt-1.5 text-[11px] text-slate-400">Nomor SPPD dapat diisi secara manual sesuai format buku registrasi kantor.</p>
                        <x-input-error :messages="$errors->get('nomor_sppd')" />
                    </div>

                    <div>
                        <x-input-label for="nomor_surat_tugas" value="Nomor Surat Tugas" />
                        <x-text-input
                            id="nomor_surat_tugas"
                            name="nomor_surat_tugas"
                            type="text"
                            class="mt-2 font-mono"
                            placeholder="Nomor Surat Tugas terkait"
                            x-model="noSuratTugas"
                        />
                        <x-input-error :messages="$errors->get('nomor_surat_tugas')" />
                    </div>
                </div>
            </section>

            {{-- Bagian Waktu, Tempat & Maksud --}}
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Waktu, Rute &amp; Maksud Perjalanan</h2>
                        <p class="mt-1 text-xs text-slate-500">Rincian pelaksanaan perjalanan dinas.</p>
                    </div>
                </div>

                <div class="grid gap-5 p-5 sm:p-6 md:grid-cols-2">
                    <div>
                        <x-input-label for="kota_asal" value="Kota Asal / Berangkat *" />
                        <x-text-input id="kota_asal" name="kota_asal" type="text" class="mt-2" x-model="kotaAsal" required />
                        <x-input-error :messages="$errors->get('kota_asal')" />
                    </div>

                    <div>
                        <x-input-label for="kota_tujuan" value="Kota / Tempat Tujuan *" />
                        <x-text-input id="kota_tujuan" name="kota_tujuan" type="text" class="mt-2" x-model="kotaTujuan" required />
                        <x-input-error :messages="$errors->get('kota_tujuan')" />
                    </div>

                    <div>
                        <x-input-label for="tanggal_berangkat" value="Tanggal Berangkat *" />
                        <x-text-input id="tanggal_berangkat" name="tanggal_berangkat" type="date" class="mt-2" x-model="tanggalBerangkat" required />
                        <x-input-error :messages="$errors->get('tanggal_berangkat')" />
                    </div>

                    <div>
                        <x-input-label for="tanggal_kembali" value="Tanggal Kembali *" />
                        <x-text-input id="tanggal_kembali" name="tanggal_kembali" type="date" class="mt-2" x-model="tanggalKembali" required />
                        <x-input-error :messages="$errors->get('tanggal_kembali')" />
                    </div>

                    <div>
                        <x-input-label for="alat_angkut" value="Alat Angkut" />
                        <x-text-input id="alat_angkut" name="alat_angkut" type="text" class="mt-2" placeholder="Contoh: Kendaraan Dinas / Mobil / Kereta Api" :value="old('alat_angkut', 'Kendaraan Dinas / Angkutan Umum')" />
                        <x-input-error :messages="$errors->get('alat_angkut')" />
                    </div>

                    <div>
                        <x-input-label for="tingkat_biaya" value="Tingkat Biaya" />
                        <x-text-input id="tingkat_biaya" name="tingkat_biaya" type="text" class="mt-2" placeholder="Contoh: Standar / Tingkat B" :value="old('tingkat_biaya', 'Tingkat Standar')" />
                        <x-input-error :messages="$errors->get('tingkat_biaya')" />
                    </div>

                    <div class="md:col-span-2">
                        <x-input-label for="maksud_perjalanan" value="Maksud Perjalanan Dinas *" />
                        <x-textarea-input id="maksud_perjalanan" name="maksud_perjalanan" rows="3" class="mt-2" x-model="maksud" required />
                        <x-input-error :messages="$errors->get('maksud_perjalanan')" />
                    </div>
                </div>
            </section>

            {{-- Bagian Rincian Biaya (Tabel Dinamis Alpine.js) --}}
            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Rincian Anggaran Biaya SPPD</h2>
                        <p class="mt-1 text-xs text-slate-500">Jumlah dihitung otomatis (Volume &times; Tarif Satuan).</p>
                    </div>
                    <div class="text-right">
                        <span class="text-xs text-slate-400 block">Total Estimasi Biaya</span>
                        <span class="text-lg font-extrabold text-emerald-700" x-text="formatRupiah(totalBiaya())"></span>
                    </div>
                </div>

                <div class="p-5 sm:p-6 space-y-4">
                    <div class="overflow-x-auto">
                        <table class="w-full min-w-[760px] text-left text-sm">
                            <thead class="bg-slate-50 text-[10px] uppercase tracking-[0.12em] text-slate-500">
                                <tr>
                                    <th class="px-3 py-2.5">Jenis Biaya *</th>
                                    <th class="px-3 py-2.5 w-24">Volume *</th>
                                    <th class="px-3 py-2.5 w-28">Satuan</th>
                                    <th class="px-3 py-2.5 w-36">Tarif Satuan (Rp) *</th>
                                    <th class="px-3 py-2.5 w-36 text-right">Jumlah (Rp)</th>
                                    <th class="px-3 py-2.5">Keterangan</th>
                                    <th class="px-3 py-2.5 w-12"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <template x-for="(item, index) in biaya" :key="index">
                                    <tr class="align-top">
                                        <td class="px-2 py-2">
                                            <select
                                                :name="'biaya[' + index + '][jenis_biaya]'"
                                                x-model="item.jenis_biaya"
                                                class="sikat-field text-xs py-1.5"
                                                required
                                            >
                                                @foreach ($jenisBiayaStandar as $jb)
                                                    <option value="{{ $jb }}">{{ $jb }}</option>
                                                @endforeach
                                            </select>
                                        </td>
                                        <td class="px-2 py-2">
                                            <input
                                                type="number"
                                                step="0.01"
                                                min="0.01"
                                                :name="'biaya[' + index + '][volume]'"
                                                x-model.number="item.volume"
                                                class="sikat-field text-xs py-1.5 text-center font-mono"
                                                required
                                            />
                                        </td>
                                        <td class="px-2 py-2">
                                            <input
                                                type="text"
                                                placeholder="Hari/OH/Tiket"
                                                :name="'biaya[' + index + '][satuan]'"
                                                x-model="item.satuan"
                                                class="sikat-field text-xs py-1.5"
                                            />
                                        </td>
                                        <td class="px-2 py-2">
                                            <input
                                                type="number"
                                                step="1"
                                                min="0"
                                                :name="'biaya[' + index + '][tarif]'"
                                                x-model.number="item.tarif"
                                                class="sikat-field text-xs py-1.5 text-right font-mono"
                                                required
                                            />
                                        </td>
                                        <td class="px-3 py-3 text-right font-mono text-xs font-bold text-emerald-700" x-text="formatRupiah(item.volume * item.tarif)">
                                        </td>
                                        <td class="px-2 py-2">
                                            <input
                                                type="text"
                                                placeholder="Catatan rincian..."
                                                :name="'biaya[' + index + '][keterangan]'"
                                                x-model="item.keterangan"
                                                class="sikat-field text-xs py-1.5"
                                            />
                                        </td>
                                        <td class="px-2 py-2 text-center">
                                            <button
                                                type="button"
                                                x-on:click="hapusBaris(index)"
                                                class="p-1.5 text-slate-400 hover:text-red-600 transition"
                                                title="Hapus baris"
                                            >
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </td>
                                    </tr>
                                </template>
                            </tbody>
                        </table>
                    </div>

                    <div class="pt-2">
                        <button
                            type="button"
                            x-on:click="tambahBaris()"
                            class="sikat-btn-secondary !text-xs !py-1.5"
                        >
                            <x-icon name="plus" class="h-3.5 w-3.5" />
                            Tambah Rincian Biaya
                        </button>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 border-t border-slate-100 p-5 sm:p-6 bg-slate-50/50">
                    <a href="{{ route('sppd.index') }}" class="sikat-btn-secondary">Batal</a>
                    <button type="submit" class="sikat-btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan SPPD
                    </button>
                </div>
            </section>
        </form>
    </div>

    @push('scripts')
    <script>
        function sppdForm(config) {
            return {
                agendaList: config.agendaList || [],
                agendaId: config.agendaId || '',
                kotaAsal: config.kotaAsal || 'Sumber, Cirebon',
                kotaTujuan: config.kotaTujuan || '',
                tanggalBerangkat: config.tanggalBerangkat || '',
                tanggalKembali: config.tanggalKembali || '',
                noSuratTugas: config.noSuratTugas || '',
                maksud: config.maksud || '',
                userId: config.userId || '',
                biaya: config.biaya && config.biaya.length ? config.biaya : [
                    { jenis_biaya: 'Transport', volume: 1, satuan: 'PP', tarif: 0, keterangan: '' },
                    { jenis_biaya: 'Uang Harian', volume: 1, satuan: 'OH', tarif: 0, keterangan: '' }
                ],
                onAgendaChange() {
                    const sel = this.agendaList.find(a => a.id == this.agendaId);
                    if (sel) {
                        this.kotaTujuan = sel.tujuan || this.kotaTujuan;
                        this.tanggalBerangkat = sel.tanggal_mulai || this.tanggalBerangkat;
                        this.tanggalKembali = sel.tanggal_selesai || this.tanggalKembali;
                        this.noSuratTugas = sel.no_surat_tugas || this.noSuratTugas;
                        this.maksud = sel.maksud || this.maksud;
                        if (sel.user_id) {
                            this.userId = sel.user_id;
                        }
                        if (sel.nilai_transport && sel.nilai_transport > 0) {
                            const tRow = this.biaya.find(b => b.jenis_biaya === 'Transport');
                            if (tRow && (!tRow.tarif || tRow.tarif == 0)) {
                                tRow.tarif = sel.nilai_transport;
                                if (!tRow.keterangan) {
                                    tRow.keterangan = 'Standar Biaya Transport PP';
                                }
                            }
                        }
                    }
                },
                tambahBaris() {
                    this.biaya.push({
                        jenis_biaya: 'Transport',
                        volume: 1,
                        satuan: 'OH',
                        tarif: 0,
                        keterangan: ''
                    });
                },
                hapusBaris(index) {
                    if (this.biaya.length > 1) {
                        this.biaya.splice(index, 1);
                    }
                },
                totalBiaya() {
                    return this.biaya.reduce((acc, row) => {
                        const sub = (parseFloat(row.volume) || 0) * (parseFloat(row.tarif) || 0);
                        return acc + sub;
                    }, 0);
                },
                formatRupiah(num) {
                    return 'Rp ' + Math.round(num || 0).toLocaleString('id-ID');
                }
            };
        }
    </script>
    @endpush
</x-app-layout>
