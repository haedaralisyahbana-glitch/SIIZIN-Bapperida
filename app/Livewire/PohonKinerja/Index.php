<?php

namespace App\Livewire\PohonKinerja;

use App\Livewire\Concerns\HasEditMode;
use App\Models\Bidang;
use App\Models\PohonKinerja;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.app')]
class Index extends Component
{
    use HasEditMode;

    public int $tahun;

    public string $deskripsi = '';

    public string $jenis_sasaran = 'Tujuan';

    public string $kode_unik = '';

    public ?int $bidang_id = null;

    public array $selected_bidang_ids = [];

    public ?int $parent_id = null;

    public ?int $editingId = null;

    public bool $showModal = false;

    public ?int $filterBidang = null;

    public function mount(): void
    {
        $this->tahun = (int) session('tahun_aktif', config('moci.tahun_aktif', 2026));
    }

    #[Computed]
    public function bidangList()
    {
        return Bidang::orderBy('id')->get();
    }

    #[Computed]
    public function roots(): Collection
    {
        return PohonKinerja::with([
            'bidang', 'bidangs', 'rencanaAksi.bidang',
            'children.bidang', 'children.bidangs', 'children.rencanaAksi.bidang',
            'children.children.bidang', 'children.children.bidangs', 'children.children.rencanaAksi.bidang',
            'children.children.children.bidang', 'children.children.children.bidangs', 'children.children.children.rencanaAksi.bidang',
            'children.children.children.children.bidang', 'children.children.children.children.bidangs', 'children.children.children.children.rencanaAksi.bidang',
        ])
            ->whereNull('parent_id')
            ->where('tahun', $this->tahun)
            ->when($this->filterBidang, function ($q) {
                $q->where(function ($sub) {
                    $sub->where('bidang_id', $this->filterBidang)
                        ->orWhereHas('bidangs', fn ($b) => $b->where('bidang.id', $this->filterBidang));
                });
            })
            ->orderBy('id')
            ->get();
    }

    #[Computed]
    public function availableParents(): Collection
    {
        $jenis = strtolower(trim($this->jenis_sasaran));

        if ($jenis === 'tujuan') {
            return new Collection;
        }

        $query = PohonKinerja::with('bidang')
            ->where('tahun', $this->tahun);

        if ($this->editingId) {
            $query->where('id', '!=', $this->editingId);
        }

        $parentTypes = match ($jenis) {
            'sasaran' => ['tujuan'],
            'program' => ['sasaran', 'sasaran strategis'],
            'kegiatan' => ['program'],
            'sub kegiatan', 'sub_kegiatan', 'subkegiatan' => ['kegiatan'],
            default => [],
        };

        if ($parentTypes === []) {
            return new Collection;
        }

        return $query->whereIn(DB::raw('LOWER(jenis_sasaran)'), $parentTypes)
            ->orderBy('id')
            ->get();
    }

    public function generateKodeOtomatis(): void
    {
        $this->kode_unik = PohonKinerja::generateKodeSipd(
            $this->jenis_sasaran,
            $this->parent_id,
            $this->tahun
        );
    }

    public function updatedJenisSasaran($value): void
    {
        $normalized = strtolower(trim($value));

        if ($normalized === 'tujuan') {
            $this->parent_id = null;
        } elseif ($this->parent_id) {
            $parent = PohonKinerja::find($this->parent_id);
            $parentTier = strtolower((string) $parent?->jenis_sasaran);
            $isValid = match ($normalized) {
                'sasaran' => $parentTier === 'tujuan',
                'program' => in_array($parentTier, ['sasaran', 'sasaran strategis'], true),
                'kegiatan' => $parentTier === 'program',
                'sub kegiatan', 'sub_kegiatan', 'subkegiatan' => $parentTier === 'kegiatan',
                default => false,
            };

            if (! $isValid || $parent?->tahun !== $this->tahun) {
                $this->parent_id = null;
            }
        }

        if ($normalized !== 'tujuan' && empty($this->parent_id)) {
            $parents = $this->availableParents;
            if ($parents->isNotEmpty()) {
                $this->parent_id = $parents->first()->id;
            }
        }

        if ($this->parent_id) {
            $parent = PohonKinerja::find($this->parent_id);
            if ($parent && empty($this->bidang_id) && $parent->bidang_id) {
                $this->bidang_id = $parent->bidang_id;
                $this->selected_bidang_ids = [$parent->bidang_id];
            }
        }

        $this->generateKodeOtomatis();
    }

    public function updatedParentId($value): void
    {
        $value = $value ? (int) $value : null;
        $this->parent_id = $value;

        if ($value) {
            $parent = PohonKinerja::find($value);
            if ($parent && $parent->bidang_id && empty($this->bidang_id)) {
                $this->bidang_id = $parent->bidang_id;
                $this->selected_bidang_ids = [$parent->bidang_id];
            }
        }

        $this->generateKodeOtomatis();
    }

    public function updatedBidangId($value): void
    {
        if ($value) {
            $this->selected_bidang_ids = [(int) $value];
        }
    }

    public function updatedSelectedBidangIds($value): void
    {
        if (! empty($value)) {
            $this->bidang_id = (int) $value[0];
        }
    }

    public function openCreate(?int $parentId = null): void
    {
        $this->requireEditMode();
        $this->resetForm();
        $this->parent_id = $parentId;

        if ($parentId) {
            $parent = PohonKinerja::where('tahun', $this->tahun)->with('bidangs')->find($parentId);
            $parentTier = strtolower((string) $parent?->jenis_sasaran);

            $this->jenis_sasaran = match ($parentTier) {
                'tujuan' => 'Sasaran',
                'sasaran', 'sasaran strategis' => 'Program',
                'program' => 'Kegiatan',
                'kegiatan' => 'Sub Kegiatan',
                default => 'Tujuan',
            };

            if ($parent?->bidangs && $parent->bidangs->isNotEmpty()) {
                $this->selected_bidang_ids = $parent->bidangs->pluck('id')->toArray();
            } elseif ($parent?->bidang_id) {
                $this->selected_bidang_ids = [$parent->bidang_id];
            }
            $this->bidang_id = ! empty($this->selected_bidang_ids) ? (int) $this->selected_bidang_ids[0] : null;
        } else {
            $this->jenis_sasaran = 'Tujuan';
            $firstBidang = Bidang::first();
            $this->selected_bidang_ids = $firstBidang ? [$firstBidang->id] : [];
            $this->bidang_id = $firstBidang?->id;
        }

        $this->generateKodeOtomatis();
        $this->showModal = true;
    }

    public function openEdit(int $id): void
    {
        $this->requireEditMode();
        $node = PohonKinerja::where('tahun', $this->tahun)->with('bidangs')->findOrFail($id);
        $this->editingId = $id;
        $this->deskripsi = $node->deskripsi;
        $this->jenis_sasaran = $node->jenis_sasaran;
        $this->kode_unik = $node->kode_unik ?? '';
        $this->parent_id = $node->parent_id;
        $this->selected_bidang_ids = $node->bidangs->pluck('id')->toArray();

        if (empty($this->selected_bidang_ids) && $node->bidang_id) {
            $this->selected_bidang_ids = [$node->bidang_id];
        }

        $this->bidang_id = ! empty($this->selected_bidang_ids) ? (int) $this->selected_bidang_ids[0] : null;

        $this->showModal = true;
    }

    public function save(): void
    {
        $this->requireEditMode();
        $normalized = strtolower(trim($this->jenis_sasaran));

        if (empty($this->selected_bidang_ids) && ! empty($this->bidang_id)) {
            $this->selected_bidang_ids = [(int) $this->bidang_id];
        }
        if (empty($this->bidang_id) && ! empty($this->selected_bidang_ids)) {
            $this->bidang_id = (int) $this->selected_bidang_ids[0];
        }

        $allowedJenis = ['Tujuan', 'Sasaran', 'Program', 'Kegiatan', 'Sub Kegiatan'];
        $existing = $this->editingId ? PohonKinerja::find($this->editingId) : null;
        if ($existing && $existing->jenis_sasaran === 'Sasaran Strategis') {
            $allowedJenis[] = 'Sasaran Strategis';
        }

        $rules = [
            'deskripsi' => 'required|string|max:500',
            'jenis_sasaran' => ['required', Rule::in($allowedJenis)],
            'kode_unik' => [
                'required',
                'string',
                'max:50',
                Rule::unique('pohon_kinerja', 'kode_unik')
                    ->where('tahun', $this->tahun)
                    ->ignore($this->editingId),
            ],
            'selected_bidang_ids' => 'required|array|min:1',
            'selected_bidang_ids.*' => 'exists:bidang,id',
        ];

        if ($normalized === 'tujuan') {
            $this->parent_id = null;
            $rules['parent_id'] = 'nullable';
        } else {
            $parentTypes = match ($normalized) {
                'sasaran' => ['tujuan'],
                'program' => ['sasaran', 'sasaran strategis'],
                'kegiatan' => ['program'],
                'sub kegiatan', 'sub_kegiatan', 'subkegiatan' => ['kegiatan'],
                default => [],
            };

            $rules['parent_id'] = [
                'required',
                'integer',
                function (string $attribute, mixed $value, \Closure $fail) use ($parentTypes): void {
                    $parent = PohonKinerja::where('tahun', $this->tahun)->find($value);
                    $parentType = strtolower((string) $parent?->jenis_sasaran);

                    if (! $parent || ! in_array($parentType, $parentTypes, true)) {
                        $fail('Parent harus berada pada tingkat sebelumnya dan tahun yang sama.');

                        return;
                    }

                    $current = $parent;
                    while ($current) {
                        if ($this->editingId && (int) $current->id === (int) $this->editingId) {
                            $fail('Parent tidak boleh menunjuk node yang sedang diubah.');

                            return;
                        }
                        $current = $current->parent;
                    }
                },
            ];
        }

        $this->validate($rules, [
            'parent_id.required' => 'Parent node wajib dipilih untuk tingkat '.$this->jenis_sasaran.'.',
            'selected_bidang_ids.required' => 'Penanggung jawab (Bidang) wajib dipilih minimal satu.',
            'selected_bidang_ids.min' => 'Penanggung jawab (Bidang) wajib dipilih minimal satu.',
            'kode_unik.required' => 'Kode nomenklatur SIPD wajib diisi.',
            'kode_unik.unique' => 'Kode nomenklatur SIPD sudah digunakan untuk tahun '.$this->tahun.'.',
        ]);

        $firstBidangId = (int) $this->selected_bidang_ids[0];

        if ($this->editingId) {
            $this->authorize('pohon-kinerja.edit');
            $node = PohonKinerja::findOrFail($this->editingId);
            $node->update([
                'deskripsi' => $this->deskripsi,
                'jenis_sasaran' => $this->jenis_sasaran,
                'kode_unik' => $this->kode_unik,
                'bidang_id' => $firstBidangId,
                'parent_id' => $this->parent_id,
            ]);

            $node->bidangs()->sync($this->selected_bidang_ids);

            $this->dispatch('notify', message: 'Node Pohon Kinerja diperbarui.', type: 'success');
        } else {
            $this->authorize('pohon-kinerja.create');

            $node = PohonKinerja::create([
                'deskripsi' => $this->deskripsi,
                'jenis_sasaran' => $this->jenis_sasaran,
                'kode_unik' => $this->kode_unik,
                'bidang_id' => $firstBidangId,
                'parent_id' => $this->parent_id,
                'tahun' => $this->tahun,
            ]);

            $node->bidangs()->sync($this->selected_bidang_ids);

            $this->dispatch('notify', message: 'Node Pohon Kinerja berhasil ditambahkan.', type: 'success');
        }

        $this->showModal = false;
        $this->resetForm();
        unset($this->roots);
    }

    public function delete(int $id): void
    {
        $this->requireEditMode();
        $this->authorize('pohon-kinerja.delete');
        PohonKinerja::where('tahun', $this->tahun)->findOrFail($id)->delete();
        $this->dispatch('notify', message: 'Node Pohon Kinerja dihapus.', type: 'success');
        unset($this->roots);
    }

    public function resetForm(): void
    {
        $this->editingId = null;
        $this->deskripsi = '';
        $this->jenis_sasaran = 'Tujuan';
        $this->kode_unik = '';
        $this->bidang_id = null;
        $this->selected_bidang_ids = [];
        $this->parent_id = null;
        $this->resetErrorBag();
    }

    public function render()
    {
        return view('livewire.pohon-kinerja.index', [
            'bidangList' => $this->bidangList,
            'availableParents' => $this->availableParents,
        ])->title('Pohon Kinerja');
    }
}
