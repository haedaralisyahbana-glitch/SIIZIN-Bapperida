@php
    $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
    $svc = $svc;
    $canExportPdf = auth()->user()->can('laporan.export-pdf');
    $canExportExcel = auth()->user()->can('laporan.export-excel');
    $approvalStatus = $this->approvalStatus;
    $approvalStyle = match($approvalStatus) {
        'disetujui' => ['bg' => '#C6F6D5', 'text' => '#22543D', 'border' => '#9AE6B4', 'label' => 'Disetujui Pimpinan'],
        'ditolak'   => ['bg' => '#FED7D7', 'text' => '#742A2A', 'border' => '#FEB2B2', 'label' => 'Ditolak / Revisi'],
        default      => ['bg' => '#FEFCBF', 'text' => '#744210', 'border' => '#ECC94B', 'label' => 'Menunggu Persetujuan'],
    };
@endphp

<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#4ADECB]">Laporan LAKIP/LKJIP</span>
        </nav>
        <h1 class="text-xl font-semibold text-[#102A43] dark:text-white">Laporan LAKIP/LKJIP {{ $tahun }}</h1>
    </div>

    <div class="mb-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="mb-1 block text-xs font-medium text-[#486581] dark:text-slate-300">Tahun</label>
            <select wire:model.live="tahun"
                class="rounded-md border border-[#D9E2EC] bg-white px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @foreach (range(($tahun - 2), ($tahun + 1)) as $th)
                    <option value="{{ $th }}">Tahun {{ $th }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-[#486581] dark:text-slate-300">Sampai Triwulan</label>
            <select wire:model.live="triwulan"
                class="rounded-md border border-[#D9E2EC] bg-white px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @foreach ([1, 2, 3, 4] as $tw)
                    <option value="{{ $tw }}">Triwulan {{ $triwulanLabel[$tw] }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="mb-1 block text-xs font-medium text-[#486581] dark:text-slate-300">Penanggung Jawab / Bidang</label>
            <select wire:model.live="filterBidang"
                class="rounded-md border border-[#D9E2EC] bg-white px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                <option value="">Semua Bidang</option>
                @foreach ($bidangList as $b)
                    <option value="{{ $b->id }}">{{ $b->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="ml-auto flex gap-2">
            <a href="{{ route('laporan.ekspor-docx', ['tahun' => $tahun, 'triwulan' => $triwulan, 'bidang' => $filterBidang]) }}"
               class="inline-flex items-center gap-2 rounded-md bg-[#F98800] hover:bg-[#E07B00] px-4 py-2 text-sm font-semibold text-white shadow-xs transition cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                Ekspor DOCX
            </a>
            @if ($canExportPdf)
                <a href="{{ route('laporan.ekspor-pdf', ['tahun' => $tahun, 'triwulan' => $triwulan, 'bidang' => $filterBidang]) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-[#9B2C2C] px-4 py-2 text-sm font-semibold text-[#9B2C2C] transition hover:bg-[#FED7D7] dark:hover:bg-red-950/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 21h10a2 2 0 002-2V9.414a1 1 0 00-.293-.707l-5.414-5.414A1 1 0 0012.586 3H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                    Ekspor PDF
                </a>
            @endif
            @if ($canExportExcel)
                <a href="{{ route('laporan.ekspor-xlsx', ['tahun' => $tahun, 'triwulan' => $triwulan, 'bidang' => $filterBidang]) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-[#0E7C3A] px-4 py-2 text-sm font-semibold text-[#0E7C3A] transition hover:bg-[#C6F6D5] dark:hover:bg-emerald-950/40">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Ekspor Excel
                </a>
                <a href="{{ route('laporan.ekspor-csv', ['tahun' => $tahun, 'triwulan' => $triwulan, 'bidang' => $filterBidang]) }}"
                   class="inline-flex items-center gap-2 rounded-md border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-sm font-semibold text-[#486581] dark:text-slate-300 transition hover:bg-[#F4F7FB] dark:hover:bg-slate-800">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                    Ekspor CSV
                </a>
            @endif
        </div>
    </div>

    <div class="rounded-md border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-slate-800 overflow-hidden">
        <div class="border-b border-[#D9E2EC] dark:border-slate-700 bg-[#4ADECB] dark:bg-cyan-900 px-4 py-3 text-slate-900 dark:text-white">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-bold">Laporan Kinerja {{ config('moci.instansi.nama') }}</p>
                    <p class="text-xs text-slate-800/80 dark:text-white/80">Periode Triwulan {{ $triwulanLabel[$triwulan] }} Tahun {{ $tahun }} &middot; Data Kinerja yang Sudah Tersimpan</p>
                </div>
                <span class="inline-flex items-center rounded-full border px-2.5 py-0.5 text-[11px] font-semibold whitespace-nowrap"
                      style="background:{{ $approvalStyle['bg'] }}; color:{{ $approvalStyle['text'] }}; border-color:{{ $approvalStyle['border'] }}">
                    {{ $approvalStyle['label'] }}
                </span>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1550px] text-sm">
                <thead>
                    <tr class="bg-[#F4F7FB] dark:bg-slate-900/60 text-left text-xs uppercase text-[#102A43] dark:text-slate-300">
                        <th class="px-3 py-2.5 font-semibold min-w-[420px]">Aktivitas & Penanggung Jawab</th>
                        <th class="px-3 py-2.5 text-center font-semibold whitespace-nowrap">Target Jadwal</th>
                        <th class="px-3 py-2.5 text-center font-semibold whitespace-nowrap">Realisasi Fisik</th>
                        <th class="px-3 py-2.5 text-center font-semibold whitespace-nowrap">% Capaian</th>
                        <th class="px-3 py-2.5 text-right font-semibold min-w-[170px] whitespace-nowrap">Anggaran & Capaian</th>
                        <th class="px-3 py-2.5 text-left font-semibold min-w-[400px]">Catatan & Rekomendasi</th>
                        <th class="px-3 py-2.5 text-center font-semibold min-w-[150px] whitespace-nowrap">Status Penyimpanan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9E2EC] dark:divide-slate-700">
                    @forelse ($this->barisLaporan as $row)
                        @php
                            $badgeColor = match($row['jenis'] ?? '') {
                                'Sub Kegiatan' => 'bg-[#2563EB] text-white',
                                default => 'bg-emerald-700 text-white',
                            };
                            $badgeText = match($row['jenis'] ?? '') {
                                'Sub Kegiatan' => 'SK',
                                default => 'IKU',
                            };
                        @endphp
                        <tr class="{{ $loop->odd ? 'bg-[#F4F7FB]/50 dark:bg-slate-900/30' : 'bg-white dark:bg-slate-800' }}">
                            <td class="px-3 py-2.5 min-w-[420px]">
                                <div class="flex items-start gap-2">
                                    <span class="inline-flex items-center justify-center rounded px-1.5 py-0.5 text-[9px] font-extrabold uppercase shrink-0 mt-0.5 {{ $badgeColor }}">
                                        {{ $badgeText }}
                                    </span>
                                    <div class="min-w-0 flex-1">
                                        <p class="font-semibold text-[#102A43] dark:text-white leading-snug">{{ $row['nama'] }}</p>
                                        <p class="text-[11px] text-[#0F766E] dark:text-[#4ADECB] font-semibold mt-0.5 whitespace-nowrap">
                                            {{ $row['penanggung_jawab'] }}
                                            @if (!empty($row['parent_nama']) && $row['parent_nama'] !== '-')
                                                <span class="text-slate-400 dark:text-slate-500 font-normal">&middot; Induk: {{ $row['parent_nama'] }}</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-3 py-2.5 text-center tabular text-[#486581] dark:text-slate-300 whitespace-nowrap">{{ $row['target_jadwal'] }}</td>
                            <td class="px-3 py-2.5 text-center tabular text-[#102A43] dark:text-slate-200 whitespace-nowrap">{{ $row['realisasi_fisik'] }}</td>
                            <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                <x-capaian-badge :capaian="(float) $row['capaian_kinerja']" />
                            </td>
                            <td class="px-3 py-2.5 text-right whitespace-nowrap">
                                @if ($row['anggaran'] > 0)
                                    <div class="inline-flex flex-col items-end text-xs">
                                        <span class="text-[11px] font-semibold text-[#102A43] dark:text-slate-200 tabular">
                                            <span class="text-[9px] text-slate-400 font-normal">Pagu:</span> Rp {{ number_format($row['anggaran'], 0, ',', '.') }}
                                        </span>
                                        <span class="text-[10px] font-bold text-[#0E7C3A] dark:text-emerald-400 tabular">
                                            <span class="text-[9px] text-emerald-600/70 dark:text-emerald-400/70 font-normal">Berhasil:</span> Rp {{ number_format($row['capaian_rp'], 0, ',', '.') }}
                                        </span>
                                    </div>
                                @else
                                    <span class="text-xs text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 text-xs min-w-[400px]">
                                @if (!empty($row['catatan_evaluasi']) || !empty($row['rekomendasi']))
                                    <div class="space-y-0.5">
                                        @if (!empty($row['catatan_evaluasi']))
                                            <p class="text-[11px] text-[#486581] dark:text-slate-300 leading-snug">
                                                <span class="font-semibold text-slate-500 dark:text-slate-400">Catatan:</span> {{ $row['catatan_evaluasi'] }}
                                            </p>
                                        @endif
                                        @if (!empty($row['rekomendasi']))
                                            <p class="text-[11px] text-[#0F766E] dark:text-[#4ADECB] leading-snug">
                                                <span class="font-semibold">Rekom:</span> {{ $row['rekomendasi'] }}
                                            </p>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-2.5 text-center whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full bg-[#C6F6D5] text-[#22543D] dark:bg-emerald-950/50 dark:text-emerald-300 px-2.5 py-0.5 text-[11px] font-semibold">
                                    Tersimpan
                                </span>
                                @if (!empty($row['disimpan_at']))
                                    <p class="text-[10px] text-slate-400 dark:text-slate-500 mt-0.5">
                                        Diperbarui {{ $row['disimpan_at'] }}
                                    </p>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-3 py-8 text-center text-sm text-[#486581] dark:text-slate-400">
                                Belum ada data kinerja yang tersimpan untuk periode Triwulan {{ $triwulanLabel[$triwulan] }} Tahun {{ $tahun }}.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
