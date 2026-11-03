@props(['selected' => null])

@foreach (range(now()->year + 1, now()->year - 4) as $tahun)
    <option value="{{ $tahun }}" @selected((int) $selected === $tahun)>{{ $tahun }}</option>
@endforeach
