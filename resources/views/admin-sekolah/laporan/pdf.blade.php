<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kinerja Guru - {{ $periode->nama_periode }}</title>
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
            font-weight: bold;
        }
        .header p {
            margin: 5px 0;
            font-size: 12px;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-section table {
            width: 100%;
        }
        .info-section td {
            padding: 3px 0;
        }
        .info-section td:first-child {
            width: 150px;
            font-weight: bold;
        }
        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table.data-table th,
        table.data-table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        table.data-table th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        table.data-table td.center {
            text-align: center;
        }
        table.data-table td.right {
            text-align: right;
        }
        .highlight-red {
            background-color: #fee;
        }
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-top: 20px;
            margin-bottom: 10px;
            border-bottom: 1px solid #333;
            padding-bottom: 5px;
        }
        .statistics {
            display: table;
            width: 100%;
            margin-bottom: 20px;
        }
        .stat-item {
            display: table-cell;
            width: 25%;
            text-align: center;
            padding: 10px;
            border: 1px solid #ddd;
        }
        .stat-value {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }
        .stat-label {
            font-size: 11px;
            color: #666;
            margin-top: 5px;
        }
        .signature-section {
            margin-top: 50px;
            text-align: right;
        }
        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        .signature-line {
            margin-top: 60px;
            border-top: 1px solid #333;
            padding-top: 5px;
        }
        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Header -->
    <div class="header">
        <h1>LAPORAN KINERJA GURU</h1>
        <p>{{ $sekolah->nama }}</p>
        <p>{{ $periode->nama_periode }} - {{ $periode->tahun_ajaran }}</p>
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <table>
            <tr>
                <td>Periode Penilaian</td>
                <td>: {{ $periode->nama_periode }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>: {{ $periode->tahun_ajaran }}</td>
            </tr>
            <tr>
                <td>Tanggal Cetak</td>
                <td>: {{ date('d F Y') }}</td>
            </tr>
        </table>
    </div>

    <!-- Statistics -->
    <div class="section-title">Ringkasan Statistik</div>
    <div class="statistics">
        <div class="stat-item">
            <div class="stat-value">{{ $statistics['total_guru'] }}</div>
            <div class="stat-label">Total Guru</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $statistics['average_nilai_akhir'] }}</div>
            <div class="stat-label">Rata-rata Nilai</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $statistics['average_nilai_atasan'] }}</div>
            <div class="stat-label">Rata-rata Penilaian Atasan</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $statistics['need_improvement']->count() }}</div>
            <div class="stat-label">Perlu Perbaikan</div>
        </div>
    </div>

    <!-- Comparison Table -->
    @if($comparisonData && count($comparisonData) > 0)
        <div class="section-title">Perbandingan Penilaian Atasan dengan Nilai Akhir</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Penilaian Atasan</th>
                    <th>Nilai Akhir</th>
                    <th>Selisih</th>
                </tr>
            </thead>
            <tbody>
                @foreach($comparisonData as $index => $data)
                    <tr class="{{ $data['is_significant'] ? 'highlight-red' : '' }}">
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $data['guru']->name }}</td>
                        <td class="center">{{ $data['guru']->nip }}</td>
                        <td class="center">{{ number_format($data['nilai_atasan'], 2) }}</td>
                        <td class="center">{{ number_format($data['nilai_akhir'], 2) }}</td>
                        <td class="center">{{ number_format($data['discrepancy'], 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p style="font-size: 10px; font-style: italic;">* Baris dengan latar belakang merah menunjukkan perbedaan signifikan (>10 poin)</p>
    @endif

    <!-- Performance Table -->
    <div class="section-title">Daftar Nilai Guru</div>
    @if($hasilPenilaian->count() > 0)
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Nilai Diri</th>
                    <th>Nilai Atasan</th>
                    <th>Nilai Sejawat</th>
                    <th>Nilai Akhir</th>
                    <th>Kategori</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasilPenilaian as $index => $hasil)
                    <tr class="{{ $hasil->nilai_akhir < 60 ? 'highlight-red' : '' }}">
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $hasil->guru->name }}</td>
                        <td class="center">{{ $hasil->guru->nip }}</td>
                        <td class="center">{{ number_format($hasil->nilai_diri, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_atasan, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_sejawat, 2) }}</td>
                        <td class="center"><strong>{{ number_format($hasil->nilai_akhir, 2) }}</strong></td>
                        <td class="center">
                            @if($hasil->nilai_akhir >= 90)
                                Sangat Baik
                            @elseif($hasil->nilai_akhir >= 75)
                                Baik
                            @elseif($hasil->nilai_akhir >= 60)
                                Cukup
                            @else
                                Kurang
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Tidak ada data hasil penilaian untuk periode ini.</p>
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p>{{ $sekolah->nama }}, {{ date('d F Y') }}</p>
            <p>Kepala Sekolah,</p>
            <div class="signature-line">
                <strong>{{ auth()->user()->name }}</strong>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>Laporan ini dicetak secara otomatis oleh sistem e-Kinerja Guru</p>
    </div>
</body>
</html>
