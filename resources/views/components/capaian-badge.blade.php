@php
    // $capaian (float), $unfavorable (bool) optional
    $cls = match(true) {
        $capaian >= 100 => ['bg' => '#C6F6D5', 'text' => '#22543D', 'border' => '#9AE6B4', 'dot' => '#0E7C3A'],
        $capaian < 50 => ['bg' => '#FED7D7', 'text' => '#742A2A', 'border' => '#FEB2B2', 'dot' => '#9B2C2C'],
        $capaian < 80 => ['bg' => '#FEFCBF', 'text' => '#744210', 'border' => '#ECC94B', 'dot' => '#C05621'],
        default => ['bg' => '#E6FFFA', 'text' => '#0F766E', 'border' => '#82E8E6', 'dot' => '#4ADECB'],
    };
    $val = number_format($capaian, 2, ',', '.');
@endphp

<span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tabular whitespace-nowrap"
      style="background:{{ $cls['bg'] }}; color:{{ $cls['text'] }}; border-color:{{ $cls['border'] }}">
    <span class="h-1.5 w-1.5 rounded-full" style="background:{{ $cls['dot'] }}"></span>
    {{ $val }}%
    @if(!empty($unfavorable)) <span title="Formula Unfavorable (Terbalik)">*</span> @endif
</span>
