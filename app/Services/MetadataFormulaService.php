<?php

namespace App\Services;

use App\Models\IndikatorRenstra;

class MetadataFormulaService
{
    public function definitionFor(IndikatorRenstra $metadata): array
    {
        return match ($metadata->formula_key) {
            'weighted_index' => [
                'type' => 'weighted_index',
                'operands' => [
                    ['key' => 'indeks_perencanaan', 'label' => 'Indeks Perencanaan', 'metadata_code' => 'RENSTRA-2025-02'],
                    ['key' => 'indeks_riset_inovasi', 'label' => 'Indeks Riset Inovasi', 'metadata_code' => 'RENSTRA-2025-03'],
                ],
            ],
            'average_i' => [
                'type' => 'average',
                'operands' => [
                    ['key' => 'i1', 'label' => 'I1 — Persentase Keselarasan RPJMD dan RKPD', 'metadata_code' => 'RENSTRA-2025-04'],
                    ['key' => 'i2', 'label' => 'I2 — Persentase Keselarasan RPJMD dan Renstra PD', 'metadata_code' => 'RENSTRA-2025-05'],
                    ['key' => 'i3', 'label' => 'I3 — Persentase Keselarasan RKPD dan Renja PD Bidang PPM', 'metadata_code' => 'RENSTRA-2025-06'],
                    ['key' => 'i4', 'label' => 'I4 — Persentase Keselarasan RKPD dan Renja PD Bidang PSDA', 'metadata_code' => 'RENSTRA-2025-07'],
                    ['key' => 'i5', 'label' => 'I5 — Persentase Keselarasan RKPD dan Renja PD Bidang Infraswil', 'metadata_code' => 'RENSTRA-2025-08'],
                ],
            ],
            'average_two' => [
                'type' => 'average',
                'operands' => [
                    ['key' => 'riset_termanfaatkan', 'label' => 'Indeks Riset yang Termanfaatkan'],
                    ['key' => 'inovasi_bapperida', 'label' => 'Indeks Inovasi Bapperida'],
                ],
            ],
            'ratio_percent' => $this->ratioDefinition($metadata->kode_indikator),
            default => ['type' => 'manual', 'operands' => []],
        };
    }

    public function evaluate(IndikatorRenstra $metadata, array $inputs, array $dependentResults = []): array
    {
        $definition = $this->definitionFor($metadata);
        $resolved = [];

        foreach ($definition['operands'] as $operand) {
            $key = $operand['key'];
            $value = $this->toNumber($inputs[$key] ?? null);

            if ($value === null && isset($operand['metadata_code'])) {
                $dependency = $dependentResults[$operand['metadata_code']] ?? null;
                $value = $this->toNumber(is_array($dependency) ? ($dependency['result'] ?? null) : $dependency);
            }

            $resolved[$key] = $value;
        }

        $values = array_values(array_filter($resolved, static fn (?float $value): bool => $value !== null));
        $type = $definition['type'];

        if ($type === 'manual') {
            return [
                'result' => null,
                'error' => 'Formula metadata belum memiliki evaluator.',
                'operands' => $resolved,
            ];
        }

        if ($type === 'average') {
            if ($values === []) {
                return $this->errorResult($resolved, 'Isi minimal satu komponen perhitungan.');
            }

            return [
                'result' => round(array_sum($values) / count($values), 2),
                'error' => null,
                'operands' => $resolved,
            ];
        }

        if ($type === 'weighted_index') {
            if ($resolved['indeks_perencanaan'] === null || $resolved['indeks_riset_inovasi'] === null) {
                return $this->errorResult($resolved, 'Indeks Perencanaan dan Indeks Riset Inovasi wajib tersedia.');
            }

            $result = (0.6 * $resolved['indeks_perencanaan'])
                + (0.4 * $resolved['indeks_riset_inovasi']);

            return [
                'result' => round($result, 2),
                'error' => null,
                'operands' => $resolved,
            ];
        }

        if ($type === 'ratio_percent') {
            $numerator = $resolved['numerator'] ?? null;
            $denominator = $resolved['denominator'] ?? null;

            if ($numerator === null || $denominator === null) {
                return $this->errorResult($resolved, 'Numerator dan denominator wajib diisi.');
            }

            if ($denominator <= 0) {
                return $this->errorResult($resolved, 'Denominator harus lebih besar dari nol.');
            }

            return [
                'result' => round(($numerator / $denominator) * 100, 2),
                'error' => null,
                'operands' => $resolved,
            ];
        }

        return $this->errorResult($resolved, 'Formula tidak dikenali.');
    }

    public function achievementAgainstTarget(?float $result, ?float $target): ?float
    {
        if ($result === null || $target === null || $target <= 0) {
            return null;
        }

        return round(($result / $target) * 100, 2);
    }

    protected function ratioDefinition(string $kode): array
    {
        $labels = match ($kode) {
            'RENSTRA-2025-04' => ['Jumlah program RKPD yang selaras dengan RPJMD', 'Jumlah total program RKPD'],
            'RENSTRA-2025-05' => ['Jumlah program Renstra PD yang selaras dengan RPJMD', 'Jumlah total program Renstra PD'],
            'RENSTRA-2025-06' => ['Jumlah program/kegiatan Renja PD yang selaras dengan RKPD', 'Jumlah total program/kegiatan Renja PD'],
            'RENSTRA-2025-07' => ['Jumlah program/kegiatan Renja PD yang selaras dengan RKPD', 'Jumlah total program/kegiatan Renja PD'],
            'RENSTRA-2025-08' => ['Jumlah program/kegiatan Renja PD yang selaras dengan RKPD', 'Jumlah total program/kegiatan Renja PD'],
            'RENSTRA-2025-09' => ['Jumlah hasil riset yang matang', 'Jumlah total hasil riset yang dihasilkan'],
            default => ['Numerator', 'Denominator'],
        };

        return [
            'type' => 'ratio_percent',
            'operands' => [
                ['key' => 'numerator', 'label' => $labels[0]],
                ['key' => 'denominator', 'label' => $labels[1]],
            ],
        ];
    }

    protected function toNumber(mixed $value): ?float
    {
        if ($value === null || $value === '') {
            return null;
        }

        if (is_string($value)) {
            $value = str_replace(',', '.', trim($value));
        }

        return is_numeric($value) ? (float) $value : null;
    }

    protected function errorResult(array $operands, string $error): array
    {
        return [
            'result' => null,
            'error' => $error,
            'operands' => $operands,
        ];
    }
}
