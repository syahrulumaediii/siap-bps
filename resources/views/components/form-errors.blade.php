@if ($errors->any())
    <div class="flex items-start gap-3 rounded-2xl border border-red-200 bg-red-50 px-4 py-3.5 text-red-900" role="alert">
        <span class="mt-0.5 grid h-7 w-7 shrink-0 place-items-center rounded-lg bg-red-100 text-red-700">
            <x-icon name="alert-triangle" class="h-4 w-4" />
        </span>
        <div class="min-w-0 flex-1">
            <p class="text-sm font-semibold">Periksa kembali data yang Anda masukkan.</p>
            <ul class="mt-1.5 space-y-1 text-xs leading-5">
                @foreach ($errors->all() as $error)
                    <li class="flex items-start gap-1.5">
                        <span class="mt-2 h-1 w-1 shrink-0 rounded-full bg-red-500"></span>
                        <span>{{ $error }}</span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
