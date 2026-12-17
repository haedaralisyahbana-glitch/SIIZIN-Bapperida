<?php

namespace App\Livewire\RencanaAksiPerubahan;

use App\Livewire\Concerns\HasEditMode;
use App\Models\Bidang;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPerubahan;
use App\Models\RencanaAksiPerubahanPengesahan;
use App\Services\MonitoringRencanaAksiService;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;
    use WithFileUploads;

    public const FIELD_PERUBAHAN = [
        'nama',
        'indikator',
        'target_indikator',
        'satuan',
        'target_tw1',
        'target_tw2',
        'target_tw3',
        'target_tw4',
        'anggaran_rp',
        'penanggung_jawab',
        'bidang_id',
        'jadwal_bulan',
    ];

    public int $tahun;

    public ?int $editingId = null;

    public ?int $rencana_aksi_id = null;

    public bool $showModal = false;

    public ?int $parent_id = null;

    public string $jenis = 'Tujuan';

    public string $nama = '';

    public string $indikator_kinerja_utama = '';

    public string $indikator = '';

    public string $target_indikator = '';

    public string $satuan = '';

    public string $target_tw1 = '';

    public string $target_tw2 = '';

    public string $target_tw3 = '';

    public string $target_tw4 = '';

    public string $anggaran_rp = '';

    public string $penanggung_jawab = '';

    public ?int $bidang_id = null;

    public array $jadwal_bulan = [];

    public bool $showPengesahan = false;

    public string $pengesahan_judul = '';

    public string $pengesahan_instansi = '';

    public string $pengesahan_tempat = '';

    public string $pengesahan_tanggal = '';

    public string $pengesahan_jabatan = '';

    public string $pengesahan_nama = '';

    public string $pengesahan_nip = '';

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
        $this->jadwal_bulan = array_fill(0, 12, false);
        $this->isiFormPengesahan();
    }

    public function generateDariRencanaAksi(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi-perubahan.create');

        $perubahanLama = RencanaAksiPerubahan::where('tahun', $this->tahun)
            ->whereNotNull('rencana_aksi_id')
            ->orderByDesc('updated_at')
            ->orderByDesc('id')
            ->get()
            ->groupBy('rencana_aksi_id')
            ->map(fn ($rows) => $rows->first());

        $generated = 0;

        DB::transaction(function () use ($perubahanLama, &$generated): void {
            RencanaAksiPerubahan::where('tahun', $this->tahun)->delete();

            $subKegiatanNodes = RencanaAksi::with(['children'])
                ->where('tahun', $this->tahun)
                ->where('jenis', RencanaAksi::JENIS_SUB_KEGIATAN)
                ->orderBy('id')
                ->get();

            foreach ($subKegiatanNodes as $sub) {
                $changeSub = RencanaAksiPerubahan::create([
                    'rencana_aksi_id' => $sub->id,
                    'parent_id' => null,
                    'tahun' => $this->tahun,
                    'jenis' => RencanaAksiPerubahan::JENIS_SUB_KEGIATAN,
                    ...$this->terapkanPerubahan($sub, $perubahanLama->get($sub->id)),
                ]);

                foreach ($sub->children as $child) {
                    RencanaAksiPerubahan::create([
                        'rencana_aksi_id' => $child->id,
                        'parent_id' => $changeSub->id,
                        'tahun' => $this->tahun,
                        'jenis' => RencanaAksiPerubahan::JENIS_RENCANA_AKSI,
                        ...$this->terapkanPerubahan($child, $perubahanLama->get($child->id)),
                    ]);
                }

                $generated++;
            }
        });

        unset($this->roots);
        $this->dispatch('notify', message: "Berhasil: {$generated} Sub Kegiatan beserta Rencana Aksinya ter-generate dari Rencana Aksi.", type: 'success');
    }

    #[Computed]
    public function roots(): Collection
    {
        return RencanaAksiPerubahan::with([
            'children.children.children.children',
        ])
            ->whereNull('parent_id')
            ->where('tahun', $this->tahun)
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function pengesahan(): ?RencanaAksiPerubahanPengesahan
    {
        return RencanaAksiPerubahanPengesahan::where('tahun', $this->tahun)->first();
    }

    #[Computed]
    public function availableParents(): Collection
    {
        $parentJenis = array_search($this->jenis, RencanaAksiPerubahan::HIERARKI);

        if ($parentJenis === false) {
            return new Collection;
        }

        return RencanaAksiPerubahan::where('tahun', $this->tahun)
            ->where('jenis', $parentJenis)
            ->when($this->editingId, fn ($q) => $q->where('id', '!=', $this->editingId))
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function bidangOptions(): Collection
    {
        return Bidang::orderBy('nama')->get();
    }

    #[Computed]
    public function sourceOptions(): Collection
    {
        return RencanaAksi::with('parent')
            ->where('tahun', $this->tahun)
            ->where('jenis', RencanaAksi::JENIS_RENCANA_AKSI)
            ->orderBy('nama')
            ->get();
    }

    public function updatedRencanAksiId($value): void
    {
        if (! $value) {
            return;
        }

        $source = RencanaAksi::where('tahun', $this->tahun)->with('parent')->find($value);
        if (! $source) {
            return;
        }

        $this->nama = (string) $source->nama;
        $this->indikator = (string) ($source->indikator ?? '');
        $this->target_indikator = (string) ($source->target_indikator ?? '');
        $this->target_tw1 = $source->target_tw1 !== null ? (string) (float) $source->target_tw1 : '';
        $this->target_tw2 = $source->target_tw2 !== null ? (string) (float) $source->target_tw2 : '';
        $this->target_tw3 = $source->target_tw3 !== null ? (string) (float) $source->target_tw3 : '';
        $this->target_tw4 = $source->target_tw4 !== null ? (string) (float) $source->target_tw4 : '';
        $this->satuan = (string) ($source->satuan ?? '');
        $this->anggaran_rp = (string) (float) $source->anggaran_rp;
        $this->penanggung_jawab = (string) ($source->penanggung_jawab ?? '');
        $this->bidang_id = $source->bidang_id;
        $this->jadwal_bulan = $source->jadwalBulanNormalized();
    }

    public function openCreate(?int $parentId = null): void
    {
        $this->requireEditMode();
        $this->resetForm();

        if ($parentId !== null) {
            $parent = RencanaAksiPerubahan::where('tahun', $this->tahun)->findOrFail($parentId);
            $this->parent_id = $parentId;
            $this->jenis = $parent->jenisAnak() ?? 'Rencana Aksi';
        } else {
            $this->jenis = 'Rencana Aksi';
        }

        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->requireEditMode();
        $node = RencanaAksiPerubahan::where('tahun', $this->tahun)->findOrFail($id);

        $this->resetForm();
        $this->editingId = $id;
        $this->rencana_aksi_id = $node->rencana_aksi_id;
        $this->parent_id = $node->parent_id;
        $this->jenis = $node->jenis;
        $this->nama = (string) $node->nama;
        $this->indikator_kinerja_utama = (string) $node->indikator_kinerja_utama;
        $this->indikator = (string) $node->indikator;
        $this->target_indikator = (string) $node->target_indikator;
        $this->satuan = (string) $node->satuan;
        $this->target_tw1 = $node->target_tw1 !== null ? (string) (float) $node->target_tw1 : '';
        $this->target_tw2 = $node->target_tw2 !== null ? (string) (float) $node->target_tw2 : '';
        $this->target_tw3 = $node->target_tw3 !== null ? (string) (float) $node->target_tw3 : '';
        $this->target_tw4 = $node->target_tw4 !== null ? (string) (float) $node->target_tw4 : '';
        $this->anggaran_rp = (string) (float) $node->anggaran_rp;
        $this->penanggung_jawab = (string) $node->penanggung_jawab;
        $this->bidang_id = $node->bidang_id;
        $this->jadwal_bulan = $node->jadwalBulanNormalized();
        $this->showModal = true;
    }

    public function updatedJenis($value): void
    {
        $parentJenis = array_search($value, RencanaAksiPerubahan::HIERARKI);

        if ($this->parent_id !== null && $parentJenis !== false) {
            $parent = RencanaAksiPerubahan::find($this->parent_id);
            if ($parent?->jenis !== $parentJenis) {
                $this->parent_id = null;
            }
        }

        if ($value === 'Tujuan') {
            $this->parent_id = null;
        }
    }

    public function save(): void
    {
        $this->requireEditMode();
        $isSubKegiatan = $this->jenis === RencanaAksiPerubahan::JENIS_SUB_KEGIATAN;
        $isRencanaAksi = $this->jenis === RencanaAksiPerubahan::JENIS_RENCANA_AKSI;

        $jenisList = implode(',', [
            RencanaAksiPerubahan::JENIS_TUJUAN,
            RencanaAksiPerubahan::JENIS_SASARAN,
            RencanaAksiPerubahan::JENIS_PROGRAM,
            RencanaAksiPerubahan::JENIS_KEGIATAN,
            RencanaAksiPerubahan::JENIS_SUB_KEGIATAN,
            RencanaAksiPerubahan::JENIS_RENCANA_AKSI,
        ]);

        $rules = [
            'jenis' => 'required|in:'.$jenisList,
            'nama' => 'required|string|max:2000',
            'indikator_kinerja_utama' => 'nullable|string|max:2000',
            'indikator' => 'nullable|string|max:2000',
            'target_indikator' => 'nullable|string|max:255',
            'satuan' => 'nullable|string|max:255',
            'anggaran_rp' => 'nullable|numeric|min:0',
            'penanggung_jawab' => 'nullable|string|max:255',
            'bidang_id' => 'nullable|integer|exists:bidang,id',
            'jadwal_bulan' => 'array|size:12',
            'jadwal_bulan.*' => 'boolean',
        ];

        if (in_array($this->jenis, [RencanaAksiPerubahan::JENIS_TUJUAN, RencanaAksiPerubahan::JENIS_SASARAN])) {
            $rules = array_merge($rules, [
                'target_tw1' => 'nullable|numeric|min:0',
                'target_tw2' => 'nullable|numeric|min:0',
                'target_tw3' => 'nullable|numeric|min:0',
                'target_tw4' => 'nullable|numeric|min:0',
            ]);
        }

        if ($isRencanaAksi) {
            $rules['rencana_aksi_id'] = 'required|integer|exists:rencana_aksi,id';
            $rules['target_indikator'] = 'required|string|max:255';
            $rules['anggaran_rp'] = 'required|numeric|min:0';
            $rules['target_tw1'] = 'required|numeric|min:0';
            $rules['target_tw2'] = 'required|numeric|min:0';
            $rules['target_tw3'] = 'required|numeric|min:0';
            $rules['target_tw4'] = 'required|numeric|min:0';
            $rules['jadwal_bulan'] = [
                'required',
                'array',
                'size:12',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    if (! in_array(true, (array) $value, true)) {
                        $fail('Pilih minimal satu bulan jadwal untuk Rencana Aksi Perubahan.');
                    }
                },
            ];
        }

        if ($this->jenis === RencanaAksiPerubahan::JENIS_TUJUAN) {
            $rules['parent_id'] = 'nullable';
        } else {
            $rules['parent_id'] = [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $parent = RencanaAksiPerubahan::where('tahun', $this->tahun)->find($value);
                    $parentJenis = array_search($this->jenis, RencanaAksiPerubahan::HIERARKI);

                    if (! $parent || $parent->jenis !== $parentJenis) {
                        $fail('Parent untuk tingkat '.$this->jenis.' harus berjenis '.$parentJenis.' pada tahun yang sama.');
                    }
                },
            ];
        }

        $this->validate($rules, [
            'parent_id.required' => 'Parent node wajib dipilih untuk tingkat '.$this->jenis.'.',
            'nama.required' => 'Uraian wajib diisi.',
        ]);

        if ($isRencanaAksi && ! in_array(true, $this->jadwal_bulan, true)) {
            $this->addError('jadwal_bulan', 'Pilih minimal satu bulan jadwal untuk Rencana Aksi Perubahan.');

            return;
        }

        $jadwal = ($isSubKegiatan || $isRencanaAksi) ? $this->jadwal_bulan : null;
        if ($jadwal !== null && ! in_array(true, $jadwal, true)) {
            $jadwal = null;
        }

        $data = [
            'rencana_aksi_id' => $this->rencana_aksi_id,
            'parent_id' => $this->jenis === RencanaAksiPerubahan::JENIS_TUJUAN ? null : $this->parent_id,
            'tahun' => $this->tahun,
            'jenis' => $this->jenis,
            'nama' => $this->nama,
            'indikator_kinerja_utama' => $this->indikator_kinerja_utama !== '' ? $this->indikator_kinerja_utama : null,
            'indikator' => $this->indikator !== '' ? $this->indikator : null,
            'target_indikator' => $this->target_indikator !== '' ? $this->target_indikator : null,
            'satuan' => $this->satuan !== '' ? $this->satuan : null,
            'target_tw1' => $this->target_tw1 !== '' ? (float) $this->target_tw1 : null,
            'target_tw2' => $this->target_tw2 !== '' ? (float) $this->target_tw2 : null,
            'target_tw3' => $this->target_tw3 !== '' ? (float) $this->target_tw3 : null,
            'target_tw4' => $this->target_tw4 !== '' ? (float) $this->target_tw4 : null,
            'anggaran_rp' => (float) ($this->anggaran_rp !== '' ? $this->anggaran_rp : 0),
            'penanggung_jawab' => $this->penanggung_jawab !== '' ? $this->penanggung_jawab : null,
            'bidang_id' => $this->bidang_id
                ?: ($this->penanggung_jawab !== '' ? app(MonitoringRencanaAksiService::class)->resolveBidangIdFromPJ($this->penanggung_jawab) : null),
            'jadwal_bulan' => $jadwal,
        ];

        if ($this->editingId) {
            $this->authorize('rencana-aksi-perubahan.edit');
            RencanaAksiPerubahan::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', message: 'Node Rencana Aksi Perubahan diperbarui.', type: 'success');
        } else {
            $this->authorize('rencana-aksi-perubahan.create');
            RencanaAksiPerubahan::create($data);
            $this->dispatch('notify', message: 'Node Rencana Aksi Perubahan berhasil ditambahkan.', type: 'success');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->roots);
    }

    public function delete(int $id): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi-perubahan.delete');
        RencanaAksiPerubahan::where('tahun', $this->tahun)->findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Node Rencana Aksi Perubahan beserta turunannya dihapus.', type: 'success');
        unset($this->roots);
    }

    public function savePengesahan(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi-perubahan.edit');
        $this->validate([
            'pengesahan_judul' => 'nullable|string|max:255',
            'pengesahan_instansi' => 'nullable|string|max:255',
            'pengesahan_tempat' => 'nullable|string|max:255',
            'pengesahan_tanggal' => 'nullable|date',
            'pengesahan_jabatan' => 'nullable|string|max:255',
            'pengesahan_nama' => 'nullable|string|max:255',
            'pengesahan_nip' => 'nullable|string|max:255',
        ]);

        RencanaAksiPerubahanPengesahan::updateOrCreate(
            ['tahun' => $this->tahun],
            [
                'judul_dokumen' => $this->pengesahan_judul !== '' ? $this->pengesahan_judul : null,
                'instansi' => $this->pengesahan_instansi !== '' ? $this->pengesahan_instansi : null,
                'tempat' => $this->pengesahan_tempat !== '' ? $this->pengesahan_tempat : null,
                'tanggal' => $this->pengesahan_tanggal !== '' ? $this->pengesahan_tanggal : null,
                'jabatan' => $this->pengesahan_jabatan !== '' ? $this->pengesahan_jabatan : null,
                'nama' => $this->pengesahan_nama !== '' ? $this->pengesahan_nama : null,
                'nip' => $this->pengesahan_nip !== '' ? $this->pengesahan_nip : null,
            ]
        );

        $this->showPengesahan = false;
        unset($this->pengesahan);
        $this->dispatch('notify', message: 'Data pengesahan disimpan.', type: 'success');
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->rencana_aksi_id = null;
        $this->parent_id = null;
        $this->jenis = 'Rencana Aksi';
        $this->nama = '';
        $this->indikator_kinerja_utama = '';
        $this->indikator = '';
        $this->target_indikator = '';
        $this->satuan = '';
        $this->target_tw1 = '';
        $this->target_tw2 = '';
        $this->target_tw3 = '';
        $this->target_tw4 = '';
        $this->anggaran_rp = '';
        $this->penanggung_jawab = '';
        $this->bidang_id = null;
        $this->jadwal_bulan = array_fill(0, 12, false);
        $this->resetErrorBag();
    }

    public function isLevelSubKegiatan(): bool
    {
        return in_array($this->jenis, [RencanaAksiPerubahan::JENIS_SUB_KEGIATAN, RencanaAksiPerubahan::JENIS_RENCANA_AKSI]);
    }

    public function isLevelSasaran(): bool
    {
        return in_array($this->jenis, [RencanaAksiPerubahan::JENIS_TUJUAN, RencanaAksiPerubahan::JENIS_SASARAN]);
    }

    public function isLevelProgramatik(): bool
    {
        return in_array($this->jenis, [RencanaAksiPerubahan::JENIS_PROGRAM, RencanaAksiPerubahan::JENIS_KEGIATAN, RencanaAksiPerubahan::JENIS_SUB_KEGIATAN, RencanaAksiPerubahan::JENIS_RENCANA_AKSI]);
    }

    #[Computed]
    public function satuanOptions(): array
    {
        return ['Persen (%)', 'Dokumen', 'Laporan', 'Orang', 'Bulan', 'Orang / Bulan (OB)', 'Paket', 'Unit', 'Berita Acara', 'Buku', 'Naskah', 'Kegiatan'];
    }

    /**
     * Susun payload node Rencana Aksi Perubahan dari node Rencana Aksi utama.
     * Field yang nilainya tidak null pada rencana aksi perubahan dan berbeda
     * dari rencana aksi utama dipakai sebagai revisi; field lain tetap mengikuti
     * rencana aksi utama.
     *
     * @return array<string, mixed>
     */
    protected function terapkanPerubahan(RencanaAksi $node, ?RencanaAksiPerubahan $perubahan): array
    {
        $data = [
            'nama' => (string) $node->nama,
            'indikator' => (string) ($node->indikator ?? ''),
            'target_indikator' => (string) ($node->target_indikator ?? ''),
            'satuan' => (string) ($node->satuan ?? ''),
            'target_tw1' => $node->target_tw1,
            'target_tw2' => $node->target_tw2,
            'target_tw3' => $node->target_tw3,
            'target_tw4' => $node->target_tw4,
            'anggaran_rp' => (float) $node->anggaran_rp,
            'penanggung_jawab' => (string) ($node->penanggung_jawab ?? ''),
            'bidang_id' => $node->bidang_id,
            'jadwal_bulan' => $node->jadwalBulanNormalized(),
        ];

        if ($perubahan === null) {
            return $data;
        }

        foreach (self::FIELD_PERUBAHAN as $field) {
            if ($perubahan->{$field} === null) {
                continue;
            }

            $nilai = $field === 'jadwal_bulan'
                ? $perubahan->jadwalBulanNormalized()
                : $perubahan->{$field};

            if (! $this->nilaiBerbeda($data[$field], $nilai)) {
                continue;
            }

            $data[$field] = $nilai;
        }

        return $data;
    }

    protected function nilaiBerbeda(mixed $dasar, mixed $revisi): bool
    {
        if (is_array($dasar) || is_bool($dasar) || is_bool($revisi)) {
            return array_map('boolval', (array) $dasar) !== array_map('boolval', (array) $revisi);
        }

        if (is_numeric($dasar) && is_numeric($revisi)) {
            return abs((float) $dasar - (float) $revisi) >= 0.005;
        }

        return (string) $dasar !== (string) $revisi;
    }

    protected function isiFormPengesahan(): void
    {
        $pengesahan = RencanaAksiPerubahanPengesahan::where('tahun', $this->tahun)->first();

        $this->pengesahan_judul = (string) ($pengesahan->judul_dokumen ?? '');
        $this->pengesahan_instansi = (string) ($pengesahan->instansi ?? '');
        $this->pengesahan_tempat = (string) ($pengesahan->tempat ?? '');
        $this->pengesahan_tanggal = $pengesahan?->tanggal?->format('Y-m-d') ?? '';
        $this->pengesahan_jabatan = (string) ($pengesahan->jabatan ?? '');
        $this->pengesahan_nama = (string) ($pengesahan->nama ?? '');
        $this->pengesahan_nip = (string) ($pengesahan->nip ?? '');
    }

    public function render()
    {
        return view('livewire.rencana-aksi-perubahan.index')->title('Rencana Aksi Perubahan');
    }
}
