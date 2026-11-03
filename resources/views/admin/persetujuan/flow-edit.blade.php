<x-app-layout>
    <div class="space-y-6">
        <x-page-header
            title="Ubah Alur Persetujuan"
            description="Perbarui nama, status, dan tahapan alur persetujuan."
            eyebrow="Akses / Persetujuan / Ubah"
        >
            <x-slot name="actions">
                <a href="{{ route('admin.persetujuan.flows.index') }}" class="sikat-btn-secondary">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali
                </a>
            </x-slot>
        </x-page-header>

        <x-form-errors />

        <form method="POST" action="{{ route('admin.persetujuan.flows.update', $flow) }}" class="space-y-6">
            @csrf
            @method('PUT')

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Informasi Alur</h2>
                        <p class="mt-1 text-xs text-slate-500">Modul {{ $flow->modul }}</p>
                    </div>
                </div>
                <div class="grid gap-5 p-5 sm:grid-cols-2 sm:p-6">
                    <div>
                        <x-input-label for="nama" value="Nama Alur *" />
                        <x-text-input id="nama" name="nama" type="text" class="mt-2" :value="old('nama', $flow->nama)" maxlength="150" required />
                        <x-input-error :messages="$errors->get('nama')" />
                    </div>
                    <div class="flex items-end">
                        <label class="flex items-center gap-2 text-sm font-medium text-slate-700">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600" @checked(old('is_active', $flow->is_active))>
                            Alur aktif
                        </label>
                    </div>
                </div>
            </section>

            <section class="sikat-card overflow-hidden">
                <div class="sikat-card-header">
                    <div>
                        <h2 class="sikat-section-title">Tahapan Persetujuan</h2>
                        <p class="mt-1 text-xs text-slate-500">Urutan tahap mengikuti data yang tersimpan.</p>
                    </div>
                </div>

                <div class="space-y-4 p-5 sm:p-6">
                    @foreach ($flow->steps as $step)
                        <div class="rounded-2xl border border-slate-200 p-4">
                            <div class="grid gap-4 md:grid-cols-[80px_1fr_220px_120px]">
                                <div>
                                    <x-input-label value="Urutan" />
                                    <p class="mt-2 font-mono text-sm font-bold text-slate-700">{{ $step->urutan }}</p>
                                </div>
                                <div>
                                    <x-input-label :for="'step-nama-'.$step->id" value="Nama Tahap *" />
                                    <x-text-input
                                        :id="'step-nama-'.$step->id"
                                        :name="'steps['.$step->id.'][nama_tahap]'"
                                        type="text"
                                        class="mt-2"
                                        :value="old('steps.'.$step->id.'.nama_tahap', $step->nama_tahap)"
                                        maxlength="100"
                                        required
                                    />
                                </div>
                                <div>
                                    <x-input-label :for="'step-role-'.$step->id" value="Role Penyetuju *" />
                                    <x-select-input :id="'step-role-'.$step->id" :name="'steps['.$step->id.'][role_penyetuju]'" class="mt-2">
                                        @foreach ($roles as $role)
                                            <option value="{{ $role->value }}" @selected(old('steps.'.$step->id.'.role_penyetuju', $step->role_penyetuju->value) === $role->value)>{{ $role->label() }}</option>
                                        @endforeach
                                    </x-select-input>
                                </div>
                                <div class="flex items-end">
                                    <label class="flex items-center gap-2 text-xs font-medium text-slate-600">
                                        <input type="hidden" name="steps[{{ $step->id }}][is_required]" value="0">
                                        <input type="checkbox" name="steps[{{ $step->id }}][is_required]" value="1" class="h-4 w-4 rounded border-slate-300 text-brand-600" @checked(old('steps.'.$step->id.'.is_required', $step->is_required))>
                                        Wajib
                                    </label>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="flex justify-end border-t border-slate-100 p-5 sm:p-6">
                    <button type="submit" class="sikat-btn-primary">
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan Alur
                    </button>
                </div>
            </section>
        </form>
    </div>
</x-app-layout>
