<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Hasil Penilaian Kinerja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
        }
        .header p {
            margin: 5px 0;
            font-size: 11px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-table {
            width: 100%;
            margin-bottom: 20px;
        }
        .info-table td {
            padding: 5px;
        }
        .info-table td:first-child {
            width: 150px;
            font-weight: bold;
        }
        .result-box {
            text-align: center;
            padding: 20px;
            background-color: #f0f0f0;
            margin: 20px 0;
            border: 2px solid #333;
        }
        .result-box .nilai {
            font-size: 36px;
            font-weight: bold;
            margin: 10px 0;
        }
        .result-box .category {
            font-size: 14px;
            font-weight: bold;
            padding: 5px 15px;
            background-color: #fff;
            display: inline-block;
            border: 1px solid #333;
        }
        .breakdown-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        .breakdown-table th,
        .breakdown-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        .breakdown-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .breakdown-table td.center {
            text-align: center;
        }
        .kpi-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            font-size: 11px;
        }
        .kpi-table th,
        .kpi-table td {
            border: 1px solid #ddd;
            padding: 6px;
        }
        .kpi-table th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .kpi-table td.center {
            text-align: center;
        }
        .notes-box {
            background-color: #f9f9f9;
            padding: 15px;
            margin: 20px 0;
            border-left: 4px solid #333;
        }
        .notes-box h3 {
            margin-top: 0;
            font-size: 14px;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
        .signature {
            margin-top: 60px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>HASIL PENILAIAN KINERJA GURU</h1>
        <p>{{ $guru->sekolah->nama }}</p>
        <p>Periode: {{ $activePeriode->nama_periode }} ({{ $activePeriode->tahun_ajaran }})</p>
    </div>

    <div class="info-section">
        <table class="info-table">
            <tr>
                <td>Nama Guru</td>
                <td>: {{ $guru->name }}</td>
            </tr>
            <tr>
                <td>NIP</td>
                <td>: {{ $guru->nip }}</td>
            </tr>
            <tr>
                <td>Mata Pelajaran</td>
                <td>: {{ $guru->mata_pelajaran ?? '-' }}</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ now()->format('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <div class="result-box">
        <p style="margin: 0; font-size: 14px;">NILAI AKHIR KINERJA</p>
        <div class="nilai">{{ number_format($hasilPenilaian->nilai_akhir, 2) }}</div>
        <div class="category">{{ $category }}</div>
    </div>

    <h3>Rincian Penilaian</h3>
    <table class="breakdown-table">
        <thead>
            <tr>
                <th>Jenis Penilaian</th>
                <th class="center">Bobot</th>
                <th class="center">Nilai</th>
                <th class="center">Kontribusi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Penilaian Diri</td>
                <td class="center">20%</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_diri, 2) }}</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_diri * 0.2, 2) }}</td>
            </tr>
            <tr>
                <td>Penilaian Atasan</td>
                <td class="center">50%</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_atasan, 2) }}</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_atasan * 0.5, 2) }}</td>
            </tr>
            <tr>
                <td>Penilaian Sejawat ({{ $peerReviewCount }} reviewer)</td>
                <td class="center">30%</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_sejawat, 2) }}</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_sejawat * 0.3, 2) }}</td>
            </tr>
            <tr style="font-weight: bold; background-color: #f0f0f0;">
                <td>TOTAL</td>
                <td class="center">100%</td>
                <td class="center">-</td>
                <td class="center">{{ number_format($hasilPenilaian->nilai_akhir, 2) }}</td>
            </tr>
        </tbody>
    </table>

    <h3>Detail Nilai per KPI</h3>
    <table class="kpi-table">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama KPI</th>
                <th>Bobot</th>
                <th>Penilaian Diri</th>
                <th>Penilaian Atasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach($penilaianDiri->detailPenilaian as $index => $detail)
                @php
                    $kpiId = $detail->kpi_id;
                    $nilaiAtasan = $penilaianAtasan->detailPenilaian->where('kpi_id', $kpiId)->first()?->nilai ?? 0;
                @endphp
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $detail->kpi->nama_kpi }}</td>
                    <td class="center">{{ $detail->kpi->bobot }}%</td>
                    <td class="center">{{ number_format($detail->nilai, 2) }}</td>
                    <td class="center">{{ number_format($nilaiAtasan, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    @if($penilaianAtasan->catatan)
        <div class="notes-box">
            <h3>Catatan dari Atasan</h3>
            <p>{{ $penilaianAtasan->catatan }}</p>
        </div>
    @endif

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
        <div class="signature">
            <p>Mengetahui,</p>
            <br><br><br>
            <p>_______________________</p>
            <p>Kepala Sekolah</p>
        </div>
    </div>
</body>
</html>
