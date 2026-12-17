@php
    $styles = [
        'aktif' => ['label' => 'Aktif', 'icon' => 'toggle_on', 'bg' => '#FFF7ED', 'text' => '#C2410C', 'border' => '#FED7AA'],
        'draft' => ['label' => 'Tersimpan', 'icon' => 'save', 'bg' => '#ECFDF5', 'text' => '#047857', 'border' => '#A7F3D0'],
        'menunggu_verifikasi' => ['label' => 'Tersimpan', 'icon' => 'save', 'bg' => '#ECFDF5', 'text' => '#047857', 'border' => '#A7F3D0'],
        'disetujui' => ['label' => 'Tersimpan', 'icon' => 'save', 'bg' => '#ECFDF5', 'text' => '#047857', 'border' => '#A7F3D0'],
        'revisi' => ['label' => 'Perlu Perbaikan', 'icon' => 'edit_note', 'bg' => '#FFF7ED', 'text' => '#C2410C', 'border' => '#FED7AA'],
    ];
    $status = $styles[$status] ?? ['label' => ucfirst((string) $status), 'icon' => 'info', 'bg' => '#F1F5F9', 'text' => '#475569', 'border' => '#CBD5E1'];
@endphp

<span aria-label="{{ $status['label'] }}@if ($status['label'] === 'Tersimpan') (Draft Bidang)@endif" class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full border px-2.5 py-1 text-[11px] font-bold shadow-sm" style="background:{{ $status['bg'] }}; color:{{ $status['text'] }}; border-color:{{ $status['border'] }}">
    <span class="material-symbols-outlined text-[14px]" aria-hidden="true">{{ $status['icon'] }}</span>
    {{ $status['label'] }}
</span>
