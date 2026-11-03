@props(['selected' => null])

@foreach (range(1, 12) as $bulan)
    <option value="{{ $bulan }}" @selected((int) $selected === $bulan)>
        {{ \Carbon\Carbon::create(2026, $bulan, 1)->translatedFormat('F') }}
    </option>
@endforeach
