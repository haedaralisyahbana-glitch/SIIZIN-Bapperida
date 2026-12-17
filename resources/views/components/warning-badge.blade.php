@php
    // $level: critical | warning | serapan | overdue | info
    $styles = [
        'critical' => ['bg' => '#FED7D7', 'text' => '#742A2A', 'border' => '#FEB2B2', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'label' => 'Kritis'],
        'warning'  => ['bg' => '#FEFCBF', 'text' => '#744210', 'border' => '#ECC94B', 'icon' => 'M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z', 'label' => 'Perhatian'],
        'serapan'  => ['bg' => '#E6FFFA', 'text' => '#0F766E', 'border' => '#82E8E6', 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1', 'label' => 'Serapan'],
        'overdue'  => ['bg' => '#EDF2F7', 'text' => '#4A5568', 'border' => '#CBD5E0', 'icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Belum Entri'],
        'info'     => ['bg' => '#E6FFFA', 'text' => '#0F766E', 'border' => '#82E8E6', 'icon' => 'M13 16h-1v-4h-1m-1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'label' => 'Info'],
    ];
    $style = $styles[$level] ?? $styles['info'];
@endphp

<span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap"
      style="background:{{ $style['bg'] }}; color:{{ $style['text'] }}; border-color:{{ $style['border'] }}">
    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $style['icon'] }}"/></svg>
    {{ $style['label'] }}
</span>
