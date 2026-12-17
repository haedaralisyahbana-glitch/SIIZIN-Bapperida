@props([
    'row',
    'triwulan',
    'bulanNama' => ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
])

@php
    $node = $row['node'];
    $jadwalNorm = $row['schedule'] ?? $node->jadwalBulanNormalized();
    $realisasi = $row['realisasi'] ?? null;
    $realisasiNorm = $realisasi ? $realisasi->realisasiBulanNormalized() : array_fill(0, 12, false);
    $maxBulanTw = $triwulan * 3;
    $persenCapaianRp = $row['anggaran'] > 0 ? round(($row['capaian_rp'] / $row['anggaran']) * 100, 1) : 0.0;
    $monitoring = $row['monitoring'] ?? null;
    $parent = $row['parent_sub_kegiatan'] ?? null;
    $parentCapaian = $row['parent_capaian'] ?? null;
    $deltaCapaian = $row['delta_capaian'] ?? null;
@endphp

<div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
    <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Pelaksanaan (12 Bulan)</p>
        <div class="mt-3 space-y-2">
            <div class="flex items-center gap-2">
                <span class="w-14 shrink-0 text-[10px] font-bold text-slate-400">Rencana</span>
                <div class="grid flex-1 grid-cols-12 gap-1">
                    @for ($i = 0; $i < 12; $i++)
                        @php $terjadwal = $jadwalNorm[$i] ?? false; $dalamTw = $i < $maxBulanTw; @endphp
                        <span class="inline-flex h-5 items-center justify-center rounded-md text-[9px] font-bold {{ $terjadwal ? ($dalamTw ? 'bg-teal-600 text-white' : 'bg-teal-200 text-teal-900 dark:bg-teal-800 dark:text-teal-100') : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-600' }}" title="{{ $bulanNama[$i] }}: {{ $terjadwal ? 'Terjadwal' : 'Tidak terjadwal' }}">{{ $bulanNama[$i][0] }}</span>
                    @endfor
                </div>
            </div>
            <div class="flex items-center gap-2">
                <span class="w-14 shrink-0 text-[10px] font-bold text-slate-400">Realisasi</span>
                <div class="grid flex-1 grid-cols-12 gap-1">
                    @for ($i = 0; $i < 12; $i++)
                        @php $terealisasi = $realisasiNorm[$i] ?? false; $dalamTw = $i < $maxBulanTw; $terjadwal = $jadwalNorm[$i] ?? false; @endphp
                        <span class="inline-flex h-5 items-center justify-center rounded-md text-[9px] font-bold {{ $terealisasi ? 'bg-emerald-600 text-white' : ($dalamTw && $terjadwal ? 'bg-amber-200 text-amber-800 dark:bg-amber-900/60 dark:text-amber-200' : 'bg-slate-100 text-slate-400 dark:bg-slate-800 dark:text-slate-600') }}" title="{{ $bulanNama[$i] }}: {{ $terealisasi ? 'Terealisasi' : 'Belum terealisasi' }}">{{ $bulanNama[$i][0] }}</span>
                    @endfor
                </div>
            </div>
        </div>
        <p class="mt-3 text-[10px] leading-relaxed text-slate-400">Hijau terealisasi · Amber terjadwal · Teal rencana</p>
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Anggaran & Capaian</p>
        @if ($row['anggaran'] > 0)
            <div class="mt-3 space-y-2">
                <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500"><span>Target</span><strong class="tabular text-slate-800 dark:text-slate-100">Rp {{ number_format($row['anggaran'], 0, ',', '.') }}</strong></div>
                <div class="flex items-center justify-between gap-2 text-[11px] text-slate-500"><span>Capaian</span><strong class="tabular text-emerald-600 dark:text-emerald-400">Rp {{ number_format($row['capaian_rp'], 0, ',', '.') }}</strong></div>
                <div class="h-1.5 overflow-hidden rounded-full bg-slate-200 dark:bg-slate-700"><div class="h-full rounded-full bg-emerald-500" style="width: {{ min(100, max(0, $persenCapaianRp)) }}%"></div></div>
                <p class="text-right text-[10px] font-bold tabular text-slate-500">{{ number_format($persenCapaianRp, 1) }}% dari pagu</p>
            </div>
        @else
            <p class="mt-3 text-xs text-slate-400">Belum ada anggaran terdaftar.</p>
        @endif
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400" aria-label="Catatan / Rekomendasi">Catatan & Rekomendasi</p>
        @if ($monitoring?->catatan_evaluasi || $monitoring?->rekomendasi)
            <div class="mt-3 space-y-2">
                @if ($monitoring->catatan_evaluasi)
                    <p class="text-xs leading-relaxed text-slate-600 dark:text-slate-300"><span class="font-bold text-slate-800 dark:text-slate-100">Catatan:</span> {{ $monitoring->catatan_evaluasi }}</p>
                @endif
                @if ($monitoring->rekomendasi)
                    <p class="text-xs leading-relaxed text-teal-700 dark:text-teal-300"><span class="font-bold">Rekomendasi:</span> {{ $monitoring->rekomendasi }}</p>
                @endif
            </div>
        @else
            <p class="mt-3 text-xs text-slate-400">Belum ada catatan evaluasi.</p>
        @endif
    </div>

    <div class="rounded-xl border border-slate-200 bg-white p-3 dark:border-slate-800 dark:bg-slate-900">
        <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Perbandingan Induk</p>
        @if ($parent)
            <p class="mt-3 line-clamp-2 text-xs font-semibold leading-relaxed text-slate-700 dark:text-slate-200">{{ $parent->nama_tampil }}</p>
            <div class="mt-2 flex items-center justify-between gap-2 text-[11px] text-slate-500"><span>Capaian SK</span><strong class="tabular text-blue-600 dark:text-blue-300">{{ $parentCapaian !== null ? number_format((float) $parentCapaian, 2, ',', '.') . '%' : '—' }}</strong></div>
            <div class="mt-1 flex items-center justify-between gap-2 text-[11px] text-slate-500"><span>Selisih RA − SK</span><strong class="tabular {{ ($deltaCapaian ?? 0) >= 0 ? 'text-emerald-600 dark:text-emerald-400' : 'text-rose-600 dark:text-rose-400' }}">{{ $deltaCapaian !== null ? ($deltaCapaian > 0 ? '+' : '') . number_format((float) $deltaCapaian, 2, ',', '.') . '%' : '—' }}</strong></div>
        @else
            <p class="mt-3 text-xs text-slate-400">Belum memiliki induk Sub Kegiatan.</p>
        @endif
    </div>
</div>
