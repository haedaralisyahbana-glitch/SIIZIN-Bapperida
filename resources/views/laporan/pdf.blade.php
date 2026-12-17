<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Kinerja TW{{ $triwulan }} {{ $tahun }}</title>
    <style>
        * { font-family: DejaVu Sans, sans-serif; }
        body { color: #102A43; margin: 0; padding: 24px; }
        .header { text-align: center; margin-bottom: 18px; border-bottom: 2px solid #4ADECB; padding-bottom: 10px; }
        .header h1 { font-size: 15px; color: #102A43; margin: 0; }
        .header h2 { font-size: 13px; color: #0891b2; margin: 4px 0 0; }
        .header p { font-size: 11px; color: #486581; margin: 4px 0 0; }
        table { width: 100%; border-collapse: collapse; font-size: 9.5px; }
        thead th { background: #4ADECB; color: #0f172a; text-align: left; padding: 6px 8px; border: 1px solid #4ADECB; text-transform: uppercase; font-weight: bold; }
        tbody td { padding: 5px 8px; border: 1px solid #D9E2EC; }
        tbody tr:nth-child(odd) { background: #F4F7FB; }
        .right { text-align: right; }
        .center { text-align: center; }
        .badge { display: inline-block; padding: 1px 6px; border-radius: 8px; font-size: 9px; }
        .pos { background: #C6F6D5; color: #22543D; }
        .warn { background: #FEFCBF; color: #744210; }
        .crit { background: #FED7D7; color: #742A2A; }
        .norm { background: #E3F8FF; color: #0891b2; }
        .footer { margin-top: 18px; font-size: 8.5px; color: #486581; font-style: italic; text-align: center; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $pemda }}</h1>
        <h2>{{ $instansi }}</h2>
        <p>Laporan Kinerja Triwulan {{ $triwulanLabel }} Tahun {{ $tahun }} &middot; Tren vs Tahun {{ $tahun - 1 }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:4%">No</th>
                <th style="width:30%">IKU / Bidang</th>
                <th class="right" style="width:10%">Target</th>
                <th class="right" style="width:10%">Realisasi</th>
                <th class="right" style="width:10%">% Capaian</th>
                <th class="right" style="width:11%">Cap. {{ $tahun - 1 }}</th>
                <th class="center" style="width:11%">Tren</th>
                <th class="center" style="width:14%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $i => $row)
                @php
                    $capNum = (float) str_replace(['%', ','], ['', '.'], $row['capaian']);
                    $cls = $row['capaian'] === '-' ? '' : ($capNum >= 100 ? 'pos' : ($capNum < 50 ? 'crit' : ($capNum < 80 ? 'warn' : 'norm')));
                @endphp
                <tr>
                    <td class="center">{{ $i + 1 }}</td>
                    <td>{{ $row['iku'] }}<br><small style="color:#0891b2">{{ $row['bidang'] }}</small></td>
                    <td class="right">{{ $row['target'] }}</td>
                    <td class="right">{{ $row['realisasi'] }}</td>
                    <td class="right">{!! $cls ? '<span class="badge '.$cls.'">'.$row['capaian'].'</span>' : $row['capaian'] !!}</td>
                    <td class="right">{{ $row['capaian_tahun_lalu'] }}</td>
                    <td class="center">{{ $row['tren'] }}</td>
                    <td class="center">{{ $row['status'] }}</td>
                </tr>
            @empty
                <tr><td colspan="8" class="center" style="padding:20px">Belum ada data untuk laporan ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <p class="footer">Dokumen diterbitkan otomatis oleh Sistem MOCI pada {{ now()->translatedFormat('d F Y H:i') }}</p>
</body>
</html>
