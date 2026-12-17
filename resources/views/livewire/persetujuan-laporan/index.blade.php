@php
    $triwulanLabel = [1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV'];
    $approval = $this->approval;
    $kpi = $this->kpi;
    $kelengkapan = $this->kelengkapanPenyimpanan;
    $isApprove = $pendingAction === 'approve';

    $statusStyle = match($approval->status) {
        'disetujui' => ['bg' => '#C6F6D5', 'text' => '#22543D', 'border' => '#9AE6B4', 'label' => 'Disetujui Pimpinan'],
        'ditolak'   => ['bg' => '#FED7D7', 'text' => '#742A2A', 'border' => '#FEB2B2', 'label' => 'Ditolak / Perlu Revisi'],
        default      => ['bg' => '#FEFCBF', 'text' => '#744210', 'border' => '#ECC94B', 'label' => 'Menunggu Persetujuan'],
    };
@endphp

<div>
    {{-- Breadcrumb + Page Title --}}
    <div class="mb-5">
        <nav class="mb-1 flex items-center gap-1.5 text-xs text-[#486581] dark:text-slate-400">
            <a href="{{ route('dashboard') }}" class="hover:text-[#4ADECB]">Home</a>
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            <span class="font-medium text-[#4ADECB]">Persetujuan Laporan Final</span>
        </nav>
        <h1 class="text-xl font-semibold text-[#102A43] dark:text-white">Persetujuan Laporan Final TW {{ $triwulanLabel[$triwulan] }} {{ $tahun }}</h1>
    </div>

    <div class="mb-5 flex flex-wrap items-end gap-3">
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
            <label class="mb-1 block text-xs font-medium text-[#486581] dark:text-slate-300">Triwulan</label>
            <select wire:model.live="triwulan"
                class="rounded-md border border-[#D9E2EC] bg-white px-3 py-2 text-sm outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20 dark:border-slate-700 dark:bg-slate-800 dark:text-white">
                @foreach ([1, 2, 3, 4] as $tw)
                    <option value="{{ $tw }}">Triwulan {{ $triwulanLabel[$tw] }}</option>
                @endforeach
            </select>
        </div>
        <div class="ml-auto">
            <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold"
                  style="background:{{ $statusStyle['bg'] }}; color:{{ $statusStyle['text'] }}; border-color:{{ $statusStyle['border'] }}">
                {{ $statusStyle['label'] }}
            </span>
        </div>
        @can('laporan.export')
            <a href="{{ route('laporan.index') }}"
               class="inline-flex items-center gap-2 rounded-md border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-sm font-medium text-[#102A43] dark:text-slate-200 transition hover:bg-[#F4F7FB] dark:hover:bg-slate-800">
                Lihat Laporan Lengkap
            </a>
        @endcan
    </div>

    {{-- KPI Ringkas --}}
    <div class="mb-6 grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-md border border-[#D9E2EC] dark:border-slate-700 border-t-4 border-t-[#4ADECB] bg-white dark:bg-slate-800 p-4">
            <p class="text-xs font-medium text-[#486581] dark:text-slate-400">Total Monitoring</p>
            <p class="mt-2 text-2xl font-bold tabular text-[#102A43] dark:text-white">{{ $kpi['total_monitoring'] }}</p>
        </div>
        <div class="rounded-md border border-[#D9E2EC] dark:border-slate-700 border-t-4 bg-white dark:bg-slate-800 p-4" style="border-top-color: {{ $kpi['avg_capaian'] >= 90 ? '#0E7C3A' : ($kpi['avg_capaian'] < 80 ? '#C05621' : '#4ADECB') }}">
            <p class="text-xs font-medium text-[#486581] dark:text-slate-400">Rata-rata Capaian</p>
            <p class="mt-2 text-2xl font-bold tabular text-[#102A43] dark:text-white">{{ number_format($kpi['avg_capaian'], 2, ',', '.') }}%</p>
        </div>
        <div class="rounded-md border border-[#D9E2EC] dark:border-slate-700 border-t-4 bg-white dark:bg-slate-800 p-4" style="border-top-color: {{ $kelengkapan['persentase_tersimpan'] >= 80 ? '#0E7C3A' : '#C05621' }}">
            <p class="text-xs font-medium text-[#486581] dark:text-slate-400">Kelengkapan Data Tersimpan</p>
            <p class="mt-2 text-2xl font-bold tabular text-[#102A43] dark:text-white">{{ number_format($kelengkapan['persentase_tersimpan'], 1, ',', '.') }}%</p>
            <p class="mt-1 text-[11px] text-[#486581] dark:text-slate-400">{{ $kelengkapan['tersimpan'] }} tersimpan / {{ $kelengkapan['total_monitoring'] }} realisasi</p>
        </div>
    </div>

    <div class="mb-6 rounded-md border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-slate-800 p-5">
        <div class="mb-3 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-[#102A43] dark:text-white">Status Penyimpanan Periode (Prasyarat Approval Final)</h2>
        </div>
        <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-md bg-[#F4F7FB] dark:bg-slate-900/50 p-3">
                <p class="text-[11px] font-medium text-[#4A5568] dark:text-slate-400">Total Monitoring</p>
                <p class="text-xl font-bold tabular text-[#102A43] dark:text-white">{{ $kelengkapan['total_monitoring'] }}</p>
            </div>
            <div class="rounded-md bg-[#F4F7FB] dark:bg-slate-900/50 p-3">
                <p class="text-[11px] font-medium text-[#22543D] dark:text-emerald-400">Tersimpan</p>
                <p class="text-xl font-bold tabular text-[#102A43] dark:text-white">{{ $kelengkapan['tersimpan'] }}</p>
            </div>
            <div class="rounded-md bg-[#F4F7FB] dark:bg-slate-900/50 p-3">
                <p class="text-[11px] font-medium text-[#744210] dark:text-amber-400">Belum Tersimpan</p>
                <p class="text-xl font-bold tabular text-[#102A43] dark:text-white">{{ $kelengkapan['belum_tersimpan'] }}</p>
            </div>
        </div>

        @if (! $kelengkapan['siap_approve'])
            <div class="mt-3 flex items-center gap-2 rounded-md border border-[#ECC94B] bg-[#FEFCBF] dark:bg-amber-950/40 dark:border-amber-800/60 px-3 py-2 text-xs text-[#744210] dark:text-amber-300">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                Laporan belum dapat disetujui. Masih ada {{ $kelengkapan['belum_tersimpan'] }} data yang belum tersimpan.
            </div>
        @else
            <div class="mt-3 flex items-center gap-2 rounded-md border border-[#9AE6B4] bg-[#C6F6D5] dark:bg-emerald-950/40 dark:border-emerald-800/60 px-3 py-2 text-xs text-[#22543D] dark:text-emerald-300">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Semua data realisasi telah tersimpan. Laporan siap untuk persetujuan final.
            </div>
        @endif
    </div>

    @canMutate('laporan.approve-final')
    <div class="mb-6 flex flex-wrap items-center gap-3 rounded-md border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-slate-800 p-4">
        <div class="mr-auto">
            <p class="text-sm font-semibold text-[#102A43] dark:text-white">Aksi Persetujuan Final</p>
            <p class="text-xs text-[#486581] dark:text-slate-400">Pimpinan memberikan persetujuan laporan final untuk Triwulan {{ $triwulanLabel[$triwulan] }} Tahun {{ $tahun }}.</p>
        </div>
        @if ($approval->status === 'disetujui')
            <span class="text-xs font-medium text-[#22543D] dark:text-emerald-400">Laporan telah disetujui pada {{ $approval->approved_at?->translatedFormat('d F Y H:i') }}</span>
            <button wire:click="openAction('reject')" type="button"
                class="rounded-md border border-[#9B2C2C] px-4 py-2 text-sm font-semibold text-[#9B2C2C] transition hover:bg-[#FED7D7]">Batal Persetujuan / Revisi</button>
        @else
            <button wire:click="openAction('approve')" type="button"
                @disabled(!$kelengkapan['siap_approve'])
                class="rounded-md bg-[#0E7C3A] px-4 py-2 text-sm font-semibold text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-50">
                Setujui Laporan Final
            </button>
            <button wire:click="openAction('reject')" type="button"
                class="rounded-md border border-[#9B2C2C] px-4 py-2 text-sm font-semibold text-[#9B2C2C] transition hover:bg-[#FED7D7]">Tolak / Minta Revisi</button>
        @endif
    </div>
    @endcanMutate

    @if ($approval->catatan)
        <div class="rounded-md border border-[#D9E2EC] dark:border-slate-700 bg-[#F4F7FB] dark:bg-slate-900/60 p-4">
            <p class="text-xs font-semibold text-[#4ADECB]">Catatan Persetujuan</p>
            <p class="mt-1 text-sm text-[#102A43] dark:text-slate-200">{{ $approval->catatan }}</p>
            @if ($approval->approvedBy)
                <p class="mt-2 text-[11px] text-[#486581] dark:text-slate-400">Oleh: {{ $approval->approvedBy->name }} &middot; {{ $approval->approved_at?->translatedFormat('d F Y H:i') }}</p>
            @endif
        </div>
    @endif

    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/60 px-4" wire:click.self="resetAction">
            <div class="w-full max-w-lg rounded-lg bg-white dark:bg-slate-800 shadow-xl border border-[#D9E2EC] dark:border-slate-700">
                <div class="rounded-t-lg px-5 py-3 {{ $isApprove ? 'bg-[#0E7C3A]' : 'bg-[#9B2C2C]' }}">
                    <h3 class="text-sm font-semibold text-white">{{ $isApprove ? 'Persetujuan Laporan Final' : 'Penolakan / Minta Revisi' }}</h3>
                    <p class="text-[11px] text-white/80">Triwulan {{ $triwulanLabel[$triwulan] }} Tahun {{ $tahun }}</p>
                </div>
                <form wire:submit="confirmAction" class="space-y-4 px-5 py-5">
                    <div class="grid grid-cols-3 gap-3 rounded-md bg-[#F4F7FB] dark:bg-slate-900/50 p-3 text-xs">
                        <div><span class="text-[#486581] dark:text-slate-400">Total Monitoring:</span> <span class="font-medium text-[#102A43] dark:text-white">{{ $kpi['total_monitoring'] }}</span></div>
                        <div><span class="text-[#486581] dark:text-slate-400">Rata-rata Capaian:</span> <span class="font-medium tabular text-[#102A43] dark:text-white">{{ number_format($kpi['avg_capaian'], 2, ',', '.') }}%</span></div>
                        <div><span class="text-[#486581] dark:text-slate-400">Tersimpan:</span> <span class="font-medium text-[#102A43] dark:text-white">{{ $kelengkapan['persentase_tersimpan'] }}%</span></div>
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-medium text-[#102A43] dark:text-slate-200">
                            {{ $isApprove ? 'Catatan (opsional)' : 'Catatan Penolakan (wajib)' }}
                        </label>
                        <textarea wire:model="catatan" rows="4"
                            class="w-full rounded-md border border-[#D9E2EC] dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-sm text-[#102A43] dark:text-white outline-none focus:border-[#4ADECB] focus:ring-2 focus:ring-[#4ADECB]/20"
                            placeholder="{{ $isApprove ? 'Catatan tambahan...' : 'Jelaskan bagian laporan yang perlu direvisi...' }}"></textarea>
                        @error('catatan') <p class="mt-1 text-xs text-[#9B2C2C]">{{ $message }}</p> @enderror
                    </div>
                    <div class="flex justify-end gap-2 border-t border-[#D9E2EC] dark:border-slate-700 pt-4">
                        <button type="button" wire:click="resetAction"
                            class="rounded-md border border-[#D9E2EC] dark:border-slate-700 px-4 py-2 text-sm font-medium text-[#102A43] dark:text-slate-200 transition hover:bg-[#F4F7FB] dark:hover:bg-slate-700">Batal</button>
                        <button type="submit" wire:loading.attr="disabled"
                            class="rounded-md px-4 py-2 text-sm font-semibold text-white transition disabled:opacity-60 {{ $isApprove ? 'bg-[#0E7C3A] hover:opacity-90' : 'bg-[#9B2C2C] hover:opacity-90' }}">
                            <span wire:loading.remove>{{ $isApprove ? 'Konfirmasi Persetujuan' : 'Konfirmasi Penolakan' }}</span>
                            <span wire:loading>Memproses...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
