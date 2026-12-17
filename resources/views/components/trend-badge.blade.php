@php
    // $arah: 'naik' | 'turun' | 'stagnan' | null
    // $selisih: float|null
    // $capaianTahunLalu: float|null
    $hasData = $arah !== null && $selisih !== null;
    $map = [
        'naik'    => ['bg' => '#C6F6D5', 'text' => '#22543D', 'border' => '#9AE6B4', 'arrow' => '&#9650;', 'label' => 'Naik'],
        'turun'   => ['bg' => '#FED7D7', 'text' => '#742A2A', 'border' => '#FEB2B2', 'arrow' => '&#9660;', 'label' => 'Turun'],
        'stagnan' => ['bg' => '#EDF2F7', 'text' => '#4A5568', 'border' => '#CBD5E0', 'arrow' => '&#9644;', 'label' => 'Stagnan'],
    ];
    $style = $map[$arah] ?? null;
@endphp

@if ($hasData && $style)
    <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold tabular whitespace-nowrap"
          style="background:{{ $style['bg'] }}; color:{{ $style['text'] }}; border-color:{{ $style['border'] }}"
          title="Capaian tahun lalu (TW {{ $triwulan ?? '' }}): {{ number_format((float) $capaianTahunLalu, 2, ',', '.') }}%">
        <span>{!! $style['arrow'] !!}</span>
        {{ $selisih > 0 ? '+' : '' }}{{ number_format((float) $selisih, 2, ',', '.') }}%
    </span>
@else
    <span class="text-xs text-[#486581]" title="Tidak ada data historis tahun lalu untuk indikator ini">-</span>
@endif
