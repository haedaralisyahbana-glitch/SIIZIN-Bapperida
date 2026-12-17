<div class="space-y-6">
    @php
        $formatNilai = static fn (?string $nilai): string => $nilai === null ? '-' : number_format((float) $nilai, 2, ',', '.');
    @endphp

    <div class="mb-1">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#0F766E] dark:text-[#4ADECB]">Metadata</span>
        </nav>
        <h1 class="text-xl font-bold text-[#102A43] dark:text-white">Metadata Indikator Tujuan, Sasaran, dan Program Renstra 2025-2029 Bapperida Kabupaten Tegal</h1>
        <p class="mt-0.5 text-xs text-[#486581] dark:text-slate-400">Acuan indikator, definisi, formula, sumber data, dan capaian 2025 untuk perhitungan kinerja.</p>
    </div>

    <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
        <div class="rounded-lg border border-[#D9E2EC] bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
            <p class="text-xs font-semibold text-[#486581] dark:text-slate-400">Periode Renstra</p>
            <p class="mt-1 text-lg font-bold text-[#102A43] dark:text-white">2025-2029</p>
        </div>
        <div class="rounded-lg border border-[#D9E2EC] bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
            <p class="text-xs font-semibold text-[#486581] dark:text-slate-400">Struktur Renstra</p>
            <p class="mt-1 text-lg font-bold text-[#102A43] dark:text-white">{{ $this->strukturRenstra->count() }} kelompok</p>
        </div>
        <div class="rounded-lg border border-[#D9E2EC] bg-white p-4 shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
            <p class="text-xs font-semibold text-[#486581] dark:text-slate-400">Jumlah Indikator</p>
            <p class="mt-1 text-lg font-bold text-[#102A43] dark:text-white">{{ $this->indikatorRenstra->count() }} indikator</p>
        </div>
    </div>

    <section class="overflow-hidden rounded-lg border border-[#D9E2EC] bg-white shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
        <div class="border-b border-[#D9E2EC] bg-[#E3F8FF] px-4 py-3 dark:border-slate-800 dark:bg-slate-900/60">
            <h2 class="text-sm font-bold text-[#102A43] dark:text-white">Struktur Tujuan, Sasaran, dan Program</h2>
            <p class="text-xs text-[#486581] dark:text-slate-400">Daftar induk dari metadata indikator Renstra.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[720px] text-sm">
                <thead>
                    <tr class="bg-[#F4F7FB] text-left text-xs uppercase text-[#102A43] dark:bg-slate-900/60 dark:text-slate-300">
                        <th class="px-3 py-2.5 font-semibold">Tingkat</th>
                        <th class="px-3 py-2.5 font-semibold">Nama Tujuan / Sasaran / Program</th>
                        <th class="px-3 py-2.5 text-center font-semibold">Jumlah Indikator</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9E2EC] dark:divide-slate-700">
                    @forelse ($this->strukturRenstra as $struktur)
                        <tr wire:key="struktur-{{ $loop->index }}" class="{{ $loop->odd ? 'bg-[#F4F7FB]/50 dark:bg-slate-900/30' : 'bg-white dark:bg-slate-800' }}">
                            <td class="whitespace-nowrap px-3 py-3">
                                <span class="inline-flex rounded-full bg-[#E3F8FF] px-2 py-1 text-[10px] font-bold text-[#0F766E] dark:bg-cyan-950/60 dark:text-[#4ADECB]">{{ $struktur['tingkat'] }}</span>
                            </td>
                            <td class="px-3 py-3 font-semibold text-[#102A43] dark:text-slate-100">{{ $struktur['nama_rencana'] }}</td>
                            <td class="px-3 py-3 text-center tabular text-[#486581] dark:text-slate-300">{{ $struktur['jumlah_indikator'] }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="px-3 py-8 text-center text-sm text-[#486581] dark:text-slate-400">Belum ada struktur metadata.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-lg border border-[#D9E2EC] bg-white shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
        <div class="border-b border-[#D9E2EC] bg-[#E3F8FF] px-4 py-3 dark:border-slate-800 dark:bg-slate-900/60">
            <h2 class="text-sm font-bold text-[#102A43] dark:text-white">Metadata Indikator</h2>
            <p class="text-xs text-[#486581] dark:text-slate-400">Formula menjadi acuan perhitungan Monev dan hasil perhitungan disimpan per triwulan.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[2400px] text-sm">
                <thead>
                    <tr class="bg-[#F4F7FB] text-left text-xs uppercase text-[#102A43] dark:bg-slate-900/60 dark:text-slate-300">
                        <th class="w-12 px-3 py-2.5 text-center font-semibold">No</th>
                        <th class="min-w-[260px] px-3 py-2.5 font-semibold">Tujuan / Sasaran / Program</th>
                        <th class="min-w-[280px] px-3 py-2.5 font-semibold">Indikator</th>
                        <th class="min-w-[360px] px-3 py-2.5 font-semibold">Definisi Operasional</th>
                        <th class="min-w-[120px] px-3 py-2.5 font-semibold">Satuan</th>
                        <th class="min-w-[360px] px-3 py-2.5 font-semibold">Formula Perhitungan</th>
                        <th class="min-w-[360px] px-3 py-2.5 font-semibold">Interpretasi Indeks</th>
                        <th class="min-w-[280px] px-3 py-2.5 font-semibold">Sumber Data</th>
                        <th class="min-w-[190px] px-3 py-2.5 font-semibold">Penanggungjawab Data</th>
                        <th class="min-w-[120px] px-3 py-2.5 font-semibold">Frekuensi</th>
                        <th class="min-w-[220px] px-3 py-2.5 text-right font-semibold">Target 2025</th>
                        <th class="min-w-[160px] px-3 py-2.5 text-right font-semibold">Realisasi 2025</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9E2EC] dark:divide-slate-700">
                    @forelse ($this->indikatorRenstra as $metadata)
                        <tr wire:key="metadata-{{ $metadata->id }}" class="align-top {{ $loop->odd ? 'bg-[#F4F7FB]/50 dark:bg-slate-900/30' : 'bg-white dark:bg-slate-800' }}">
                            <td class="px-3 py-3 text-center tabular text-[#486581] dark:text-slate-300">{{ $metadata->urutan }}</td>
                            <td class="min-w-[260px] px-3 py-3">
                                <span class="inline-flex rounded-full bg-[#E3F8FF] px-2 py-1 text-[10px] font-bold text-[#0F766E] dark:bg-cyan-950/60 dark:text-[#4ADECB]">{{ $metadata->tingkat }}</span>
                                <p class="mt-1.5 font-semibold text-[#102A43] dark:text-slate-100">{{ $metadata->nama_rencana }}</p>
                            </td>
                            <td class="min-w-[280px] px-3 py-3 font-semibold text-[#0F766E] dark:text-[#4ADECB]">{{ $metadata->indikator }}</td>
                            <td class="min-w-[360px] px-3 py-3 text-xs leading-relaxed text-[#486581] dark:text-slate-300">{{ $metadata->definisi_operasional }}</td>
                            <td class="min-w-[120px] px-3 py-3 text-xs text-[#486581] dark:text-slate-300">{{ $metadata->satuan }}</td>
                            <td class="min-w-[360px] whitespace-pre-line px-3 py-3 font-mono text-[11px] leading-relaxed text-[#102A43] dark:text-slate-200">{{ $metadata->formula_perhitungan }}</td>
                            <td class="min-w-[360px] px-3 py-3 text-xs leading-relaxed text-[#486581] dark:text-slate-300">{{ $metadata->interpretasi_indeks }}</td>
                            <td class="min-w-[280px] px-3 py-3 text-xs leading-relaxed text-[#486581] dark:text-slate-300">{{ $metadata->sumber_data }}</td>
                            <td class="min-w-[190px] px-3 py-3 text-xs text-[#486581] dark:text-slate-300">{{ $metadata->penanggung_jawab_data }}</td>
                            <td class="min-w-[120px] whitespace-nowrap px-3 py-3 text-xs text-[#486581] dark:text-slate-300">{{ $metadata->frekuensi_pengukuran }}</td>
                            <td class="min-w-[220px] px-3 py-3 text-right">
                                <span class="block font-bold tabular text-[#102A43] dark:text-slate-100">{{ $formatNilai($metadata->target_2025) }}</span>
                                @if ($metadata->keterangan_target_2025)
                                    <span class="mt-1 block text-[10px] leading-relaxed text-[#486581] dark:text-slate-400">{{ $metadata->keterangan_target_2025 }}</span>
                                @endif
                            </td>
                            <td class="min-w-[160px] px-3 py-3 text-right font-bold tabular text-[#0E7C3A] dark:text-emerald-400">{{ $formatNilai($metadata->realisasi_2025) }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="12" class="px-3 py-8 text-center text-sm text-[#486581] dark:text-slate-400">Belum ada metadata indikator.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="overflow-hidden rounded-lg border border-[#D9E2EC] bg-white shadow-xs dark:border-slate-800 dark:bg-[#1E293B]">
        <div class="border-b border-[#D9E2EC] bg-[#E3F8FF] px-4 py-3 dark:border-slate-800 dark:bg-slate-900/60">
            <h2 class="text-sm font-bold text-[#102A43] dark:text-white">Keterangan Penghitungan</h2>
            <p class="text-xs text-[#486581] dark:text-slate-400">Komponen dan rumus yang menjadi dasar perhitungan indikator Renstra.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full min-w-[820px] text-sm">
                <thead>
                    <tr class="bg-[#F4F7FB] text-left text-xs uppercase text-[#102A43] dark:bg-slate-900/60 dark:text-slate-300">
                        <th class="w-48 px-3 py-2.5 font-semibold">Kode</th>
                        <th class="min-w-[360px] px-3 py-2.5 font-semibold">Uraian</th>
                        <th class="min-w-[420px] px-3 py-2.5 font-semibold">Keterangan Penghitungan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-[#D9E2EC] dark:divide-slate-700">
                    @foreach ($this->keteranganPenghitungan as $keterangan)
                        <tr wire:key="keterangan-{{ $loop->index }}" class="{{ $loop->odd ? 'bg-[#F4F7FB]/50 dark:bg-slate-900/30' : 'bg-white dark:bg-slate-800' }}">
                            <td class="px-3 py-3 font-mono text-xs font-semibold text-[#0F766E] dark:text-[#4ADECB]">{{ $keterangan['kode'] }}</td>
                            <td class="px-3 py-3 text-xs font-semibold text-[#102A43] dark:text-slate-100">{{ $keterangan['uraian'] }}</td>
                            <td class="px-3 py-3 text-xs leading-relaxed text-[#486581] dark:text-slate-300">{{ $keterangan['keterangan'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>
</div>
