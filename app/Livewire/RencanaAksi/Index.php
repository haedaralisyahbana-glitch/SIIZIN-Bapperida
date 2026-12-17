<?php

namespace App\Livewire\RencanaAksi;

use App\Livewire\Concerns\HasEditMode;
use App\Models\Bidang;
use App\Models\PohonKinerja;
use App\Models\RencanaAksi;
use App\Models\RencanaAksiPengesahan;
use App\Services\MonitoringRencanaAksiService;
use App\Services\RencanaAksiImport;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Throwable;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;
    use WithFileUploads;

    public int $tahun;

    public ?int $editingId = null;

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

    public bool $showImport = false;

    public string $importJson = '';

    public $importFile = null;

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

    public function generateDariPohonKinerja(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi.create');

        $jsonMap = [
            0 => [
                'Menyusun dokumen Renja 2027',
                'Perubahan Renja Awal Renja 2027',
                'Penyusunan Rancangan Awal RKPD untuk rumpun Pemerintahan',
                'Penyusunan Rancangan Akhir RKPD untuk rumpun Pemerintahan',
                'Perubahan Rancangan RKPD untuk rumpun Pemerintahan',
                'Penetapan Rancangan Akhir RKPD untuk rumpun Pemerintahan',
                'Penetapan Perubahan RKPD untuk rumpun Pemerintahan',
                'Menyelenggarakan konsultasi publik',
                'Musyawarah Perencanaan Pembangunan (Musrenbang)',
                'Forum OPD Ranwal',
            ],
            1 => [
                'Penyusunan dokumen Perencanaan Pembangunan Daerah',
                'Perencanaan Pembangunan Daerah Bidang Pemerintahan',
                'Perencanaan Pembangunan Daerah Bidang Perekonomian',
                'Perencanaan Pembangunan Daerah Bidang Infrastruktur',
                'Perencanaan Pembangunan Daerah Bidang Manusia',
            ],
            2 => [
                'Menyusunan dokumen Laporan Kinerja (LKJIP)',
                'Laporan Evaluasi Capaian Renia',
                'Laporan Pelayanan Capaian Renia',
            ],
            3 => [
                'Melaksanakan pembayaran gaji dan tunjangan ASN',
                'Gaji PPPK Paruh Waktu',
            ],
            4 => [
                'Menyusun laporan Administrasi Keuangan',
                'Dokumen Laporan Bulanan APBD',
                'Dokumen Lap Realisasi Keuangan',
                'Dokumen Neraca',
                'Dokumen LO',
                'Dokumen LPE',
            ],
            5 => [
                'Mengikuti pendidikan dan pelatihan',
                'Fasilitas dan pembinaan pelaksanaan penelitian, pengembangan, dan penerapan',
                'Konsep PRI',
                'Pelaksanaan PRI',
                'IDEA',
            ],
            6 => [
                'Penyediaan komponen instalasi listrik/penerangan bangunan kantor',
                'Peralatan Kantor (alat tulis kantor dll)',
                'Bahan Logistik Kantor',
                'Natura',
                'Pakan',
                'Bahan Lainnya',
                'Penyediaan Peralatan dan Perlengkapan',
                'Perlengkapan Kantor (bahan pembersih dll)',
                'Penyediaan Cetak dan Penggandaan',
                'Cetak & Penggand Adm Keuangan',
                'Cetak & Penggand Adm Peraturan',
                'Fotocopy SPJ',
                'Fotocopy Adm. Umum',
                'Penyediaan Surat kabar/majalah, peraturan perundang-undangan',
                'Penyediaan makan minum rapat dan terlaksananya perjalanan dinas',
                'Pelaksanaan Pengadaan Kendaraan Dinas atau kendaraan dinas jabatan',
                'Pelaksanaan pengadaan peralatan dan mesin lainnya',
                'Penyediaan perangko dan materai',
            ],
            7 => [
                'Pembayaran tagihan komunikasi, air, dan listrik',
            ],
            8 => [
                'Penyediaan BPJS Ketenagakerjaan dan Kesehatan PPPK Paruh Waktu',
                'Jasa Tenaga Kebersihan',
            ],
            9 => [
                'Penyediaan Jaminan Tamu',
                'Peringatan Hari Jadi Kabupaten',
                'Peringatan Hari HUT RI',
            ],
            10 => [
                'Pemeliharaan kendaraan dinas atau kendaraan dinas jabatan',
                'Perpanjangan STNK',
                'Penyediaan BBM',
                'Pemeliharaan BBM',
                'Pemeliharaan Motor',
                'Pemeliharaan mebeleur',
                'Pemeliharaan peralatan dan mesin lainnya',
                'Pemeliharaan Akses Internet/Wifi',
                'Pemeliharaan Laptop',
                'Pemeliharaan Printer',
                'Pemeliharaan AC',
                'Pemeliharaan gedung Gedung Bappeda',
                'Gedung Dadali',
            ],
            11 => [
                'Penyelenggaraan Evaluasi Kinerja Penyelenggaraan Pemerintahan Daerah',
                'Penyelenggaraan Musrenbang Kabupaten',
                'Penyelenggaraan Rapat Koordinasi',
                'Penyusunan Buku Profil Daerah',
                'Rapat Koordinasi',
                'Penyelenggaraan Forum Satu Data Indonesia',
                'Penyusunan Analisis Data untuk masukan dokumen RKPD dan evaluasi dokumen RKPD dan Pelaksanaan',
            ],
            12 => [
                'Penyusunan Laporan Hasil Pengendalian Pelaksanaan',
                'Menyusun Laporan Monitoring Dan Evaluasi Berkala Pelaksanaan Pembangunan Daerah',
            ],
            13 => [
                'Pelaksanaan Monitoring dan Evaluasi dalam Penyusunan Renstra/Renja Perangkat Daerah',
            ],
            14 => [
                'Menyusun naskah kebijakan berbasis hasil riset',
                'LSI 2',
                'Kajian Kambing Domba',
                'IKUB',
                'Riset Mandiri',
                'DDDT Guci',
                'RADD Guci',
            ],
            15 => [
                'Penyusunan dan pembinaan untuk peningkatan perlindungan dan pemanfaatan kekayaan intelektual (pelatihan PIG, IG)',
            ],
            16 => [
                'Kontestasi inovasi bagi Perangkat Daerah dan Penyelenggaraan Penilaian',
            ],
            17 => [
                'Penghargaan Inovasi Bagi Perangkat Daerah dan Fasilitas (Pendampingan Pelaksanaan TLA Award, Wawancara, Gelar Produk dan Presentasi)',
            ],
        ];

        DB::transaction(function () use ($jsonMap) {
            RencanaAksi::where('tahun', $this->tahun)->delete();

            $subKegiatanNodes = PohonKinerja::with(['bidangs'])
                ->where('tahun', $this->tahun)
                ->whereIn(DB::raw('LOWER(jenis_sasaran)'), ['sub kegiatan', 'sub_kegiatan', 'subkegiatan'])
                ->orderBy('id')
                ->get();

            foreach ($subKegiatanNodes as $index => $sub) {
                $raSub = RencanaAksi::create([
                    'parent_id' => null,
                    'tahun' => $this->tahun,
                    'jenis' => RencanaAksi::JENIS_SUB_KEGIATAN,
                    'nama' => $sub->deskripsi,
                    'indikator' => null,
                    'target_indikator' => $sub->target_output,
                    'satuan' => null,
                    'anggaran_rp' => $sub->pagu_anggaran ?? 0,
                    'penanggung_jawab' => $sub->penanggung_jawab_label,
                    'bidang_id' => $sub->bidang_id ?? $sub->bidangs->first()?->id,
                    'jadwal_bulan' => array_fill(0, 12, true),
                ]);

                $aksiList = $jsonMap[$index % count($jsonMap)] ?? ['Pelaksanaan Sub Kegiatan'];

                foreach ($aksiList as $namaAksi) {
                    RencanaAksi::create([
                        'parent_id' => $raSub->id,
                        'tahun' => $this->tahun,
                        'jenis' => RencanaAksi::JENIS_RENCANA_AKSI,
                        'nama' => $namaAksi,
                        'indikator' => null,
                        'target_indikator' => $sub->target_output,
                        'satuan' => null,
                        'anggaran_rp' => 0,
                        'penanggung_jawab' => $sub->penanggung_jawab_label,
                        'bidang_id' => $sub->bidang_id ?? $sub->bidangs->first()?->id,
                        'jadwal_bulan' => array_fill(0, 12, true),
                    ]);
                }
            }
        });

        unset($this->roots);
        $this->dispatch('notify', message: 'Rencana Aksi berhasil di-generate dengan detail Rencana Aksi.', type: 'success');
    }

    #[Computed]
    public function roots(): Collection
    {
        return RencanaAksi::with([
            'children.children.children.children',
        ])
            ->whereNull('parent_id')
            ->where('tahun', $this->tahun)
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function pengesahan(): ?RencanaAksiPengesahan
    {
        return RencanaAksiPengesahan::where('tahun', $this->tahun)->first();
    }

    #[Computed]
    public function availableParents(): Collection
    {
        $parentJenis = array_search($this->jenis, RencanaAksi::HIERARKI);

        if ($parentJenis === false) {
            return new Collection;
        }

        return RencanaAksi::where('tahun', $this->tahun)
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

    public function openCreate(?int $parentId = null): void
    {
        $this->requireEditMode();
        $this->resetForm();

        if ($parentId !== null) {
            $parent = RencanaAksi::where('tahun', $this->tahun)->findOrFail($parentId);
            $this->parent_id = $parentId;
            $this->jenis = $parent->jenisAnak() ?? 'Rencana Aksi';

            if ($parent->isSubKegiatan()) {
                $this->target_indikator = (string) ($parent->target_indikator ?? '');
                $this->target_tw1 = $parent->target_tw1 !== null ? (string) (float) $parent->target_tw1 : '';
                $this->target_tw2 = $parent->target_tw2 !== null ? (string) (float) $parent->target_tw2 : '';
                $this->target_tw3 = $parent->target_tw3 !== null ? (string) (float) $parent->target_tw3 : '';
                $this->target_tw4 = $parent->target_tw4 !== null ? (string) (float) $parent->target_tw4 : '';
                $this->anggaran_rp = (float) $parent->anggaran_rp > 0 ? (string) (float) $parent->anggaran_rp : '';
                $this->penanggung_jawab = (string) ($parent->penanggung_jawab ?? '');
                $this->bidang_id = $parent->bidang_id;
                $this->jadwal_bulan = $parent->jadwalBulanNormalized();
            }
        } else {
            $this->jenis = 'Rencana Aksi';
        }

        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->requireEditMode();
        $node = RencanaAksi::where('tahun', $this->tahun)->findOrFail($id);

        $this->resetForm();
        $this->editingId = $id;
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
        $parentJenis = array_search($value, RencanaAksi::HIERARKI);

        if ($this->parent_id !== null && $parentJenis !== false) {
            $parent = RencanaAksi::find($this->parent_id);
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
        $isSubKegiatan = $this->jenis === RencanaAksi::JENIS_SUB_KEGIATAN;
        $isRencanaAksi = $this->jenis === RencanaAksi::JENIS_RENCANA_AKSI;

        $jenisList = implode(',', [
            RencanaAksi::JENIS_TUJUAN,
            RencanaAksi::JENIS_SASARAN,
            RencanaAksi::JENIS_PROGRAM,
            RencanaAksi::JENIS_KEGIATAN,
            RencanaAksi::JENIS_SUB_KEGIATAN,
            RencanaAksi::JENIS_RENCANA_AKSI,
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

        if (in_array($this->jenis, [RencanaAksi::JENIS_TUJUAN, RencanaAksi::JENIS_SASARAN])) {
            $rules = array_merge($rules, [
                'target_tw1' => 'nullable|numeric|min:0',
                'target_tw2' => 'nullable|numeric|min:0',
                'target_tw3' => 'nullable|numeric|min:0',
                'target_tw4' => 'nullable|numeric|min:0',
            ]);
        }

        if ($isRencanaAksi) {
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
                        $fail('Pilih minimal satu bulan jadwal untuk Rencana Aksi.');
                    }
                },
            ];
        }

        if ($this->jenis === RencanaAksi::JENIS_TUJUAN) {
            $rules['parent_id'] = 'nullable';
        } else {
            $rules['parent_id'] = [
                'required',
                function (string $attribute, mixed $value, \Closure $fail) {
                    $parent = RencanaAksi::where('tahun', $this->tahun)->find($value);
                    $parentJenis = array_search($this->jenis, RencanaAksi::HIERARKI);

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
            $this->addError('jadwal_bulan', 'Pilih minimal satu bulan jadwal untuk Rencana Aksi.');

            return;
        }

        $jadwal = ($isSubKegiatan || $isRencanaAksi) ? $this->jadwal_bulan : null;
        if ($jadwal !== null && ! in_array(true, $jadwal, true)) {
            $jadwal = null;
        }

        $data = [
            'parent_id' => $this->jenis === RencanaAksi::JENIS_TUJUAN ? null : $this->parent_id,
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
            $this->authorize('rencana-aksi.edit');
            RencanaAksi::findOrFail($this->editingId)->update($data);
            $this->dispatch('notify', message: 'Node Rencana Aksi diperbarui.', type: 'success');
        } else {
            $this->authorize('rencana-aksi.create');
            RencanaAksi::create($data);
            $this->dispatch('notify', message: 'Node Rencana Aksi berhasil ditambahkan.', type: 'success');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->roots);
    }

    public function delete(int $id): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi.delete');
        RencanaAksi::where('tahun', $this->tahun)->findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Node Rencana Aksi beserta turunannya dihapus.', type: 'success');
        unset($this->roots);
    }

    public function importJsonText(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi.create');
        $this->validate(['importJson' => 'required|string']);

        try {
            $stats = app(RencanaAksiImport::class)->fromJson($this->importJson, $this->tahun);
        } catch (Throwable $e) {
            $this->dispatch('notify', message: 'Import JSON gagal: '.$e->getMessage(), type: 'error');

            return;
        }

        $this->selesaiImport($stats);
    }

    public function importFile(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi.create');
        $this->validate([
            'importFile' => 'required|file|mimes:xlsx,xls,json,txt|max:20480',
        ]);

        try {
            if (preg_match('/\.xlsx?$/i', (string) $this->importFile->getClientOriginalName())) {
                $stats = app(RencanaAksiImport::class)->fromXlsx($this->importFile->getRealPath(), $this->tahun);
            } else {
                $stats = app(RencanaAksiImport::class)->fromJson(
                    (string) file_get_contents($this->importFile->getRealPath()),
                    $this->tahun
                );
            }
        } catch (Throwable $e) {
            $this->dispatch('notify', message: 'Import file gagal: '.$e->getMessage(), type: 'error');

            return;
        }

        $this->selesaiImport($stats);
    }

    /**
     * @param  array<string, mixed>  $stats
     */
    protected function selesaiImport(array $stats): void
    {
        $this->importJson = '';
        $this->importFile = null;
        $this->showImport = false;
        $this->isiFormPengesahan();
        unset($this->roots, $this->pengesahan);

        $this->dispatch(
            'notify',
            message: 'Import Rencana Aksi berhasil: '.(int) $stats['created'].' node dibuat.',
            type: 'success'
        );
    }

    public function savePengesahan(): void
    {
        $this->requireEditMode();
        $this->authorize('rencana-aksi.edit');
        $this->validate([
            'pengesahan_judul' => 'nullable|string|max:255',
            'pengesahan_instansi' => 'nullable|string|max:255',
            'pengesahan_tempat' => 'nullable|string|max:255',
            'pengesahan_tanggal' => 'nullable|date',
            'pengesahan_jabatan' => 'nullable|string|max:255',
            'pengesahan_nama' => 'nullable|string|max:255',
            'pengesahan_nip' => 'nullable|string|max:255',
        ]);

        RencanaAksiPengesahan::updateOrCreate(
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
        $this->parent_id = null;
        $this->jenis = 'Tujuan';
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
        return in_array($this->jenis, [RencanaAksi::JENIS_SUB_KEGIATAN, RencanaAksi::JENIS_RENCANA_AKSI]);
    }

    public function isLevelSasaran(): bool
    {
        return in_array($this->jenis, [RencanaAksi::JENIS_TUJUAN, RencanaAksi::JENIS_SASARAN]);
    }

    public function isLevelProgramatik(): bool
    {
        return in_array($this->jenis, [RencanaAksi::JENIS_PROGRAM, RencanaAksi::JENIS_KEGIATAN, RencanaAksi::JENIS_SUB_KEGIATAN, RencanaAksi::JENIS_RENCANA_AKSI]);
    }

    /**
     * @return array<int, string>
     */
    #[Computed]
    public function satuanOptions(): array
    {
        return ['Persen (%)', 'Dokumen', 'Laporan', 'Orang', 'Bulan', 'Orang / Bulan (OB)', 'Paket', 'Unit', 'Berita Acara', 'Buku', 'Naskah', 'Kegiatan'];
    }

    protected function isiFormPengesahan(): void
    {
        $pengesahan = RencanaAksiPengesahan::where('tahun', $this->tahun)->first();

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
        return view('livewire.rencana-aksi.index')->title('Rencana Aksi');
    }
}
