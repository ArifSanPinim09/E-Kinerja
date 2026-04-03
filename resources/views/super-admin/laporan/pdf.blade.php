<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Global Kinerja Guru</title>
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
        <h1>LAPORAN GLOBAL KINERJA GURU</h1>
        @if($yayasan)
            <p>{{ $yayasan->nama }}</p>
        @endif
        @if($sekolah)
            <p>{{ $sekolah->nama }}</p>
        @endif
        @if($periode)
            <p>{{ $periode->nama_periode }} - {{ $periode->tahun_ajaran }}</p>
        @else
            <p>Semua Periode</p>
        @endif
    </div>

    <!-- Info Section -->
    <div class="info-section">
        <table>
            @if($yayasan)
            <tr>
                <td>Yayasan</td>
                <td>: {{ $yayasan->nama }}</td>
            </tr>
            @endif
            @if($sekolah)
            <tr>
                <td>Sekolah</td>
                <td>: {{ $sekolah->nama }}</td>
            </tr>
            @endif
            @if($periode)
            <tr>
                <td>Periode Penilaian</td>
                <td>: {{ $periode->nama_periode }}</td>
            </tr>
            <tr>
                <td>Tahun Ajaran</td>
                <td>: {{ $periode->tahun_ajaran }}</td>
            </tr>
            @endif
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
            <div class="stat-value">{{ $statistics['total_sekolah'] }}</div>
            <div class="stat-label">Total Sekolah</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $statistics['total_guru'] }}</div>
            <div class="stat-label">Total Guru</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ number_format($statistics['average_nilai'], 2) }}</div>
            <div class="stat-label">Rata-rata Nilai</div>
        </div>
        <div class="stat-item">
            <div class="stat-value">{{ $needsImprovement->count() }}</div>
            <div class="stat-label">Perlu Perbaikan</div>
        </div>
    </div>

    <!-- Top Performers Table -->
    @if($topPerformers && $topPerformers->count() > 0)
        <div class="section-title">Guru Berprestasi Terbaik</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>Peringkat</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Sekolah</th>
                    <th>Nilai Diri</th>
                    <th>Nilai Atasan</th>
                    <th>Nilai Sejawat</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($topPerformers as $index => $hasil)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $hasil->guru->name }}</td>
                        <td class="center">{{ $hasil->guru->nip }}</td>
                        <td>{{ $hasil->guru->sekolah->nama }}</td>
                        <td class="center">{{ number_format($hasil->nilai_diri, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_atasan, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_sejawat, 2) }}</td>
                        <td class="center"><strong>{{ number_format($hasil->nilai_akhir, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Needs Improvement Table -->
    @if($needsImprovement && $needsImprovement->count() > 0)
        <div class="section-title">Guru yang Memerlukan Pembinaan</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Guru</th>
                    <th>NIP</th>
                    <th>Sekolah</th>
                    <th>Nilai Diri</th>
                    <th>Nilai Atasan</th>
                    <th>Nilai Sejawat</th>
                    <th>Nilai Akhir</th>
                </tr>
            </thead>
            <tbody>
                @foreach($needsImprovement as $index => $hasil)
                    <tr class="highlight-red">
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $hasil->guru->name }}</td>
                        <td class="center">{{ $hasil->guru->nip }}</td>
                        <td>{{ $hasil->guru->sekolah->nama }}</td>
                        <td class="center">{{ number_format($hasil->nilai_diri, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_atasan, 2) }}</td>
                        <td class="center">{{ number_format($hasil->nilai_sejawat, 2) }}</td>
                        <td class="center"><strong>{{ number_format($hasil->nilai_akhir, 2) }}</strong></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <p style="font-size: 10px; font-style: italic;">* Guru dengan nilai di bawah 60 memerlukan pembinaan khusus</p>
    @endif

    <!-- Performance by School -->
    @if($hasilPerSekolah && $hasilPerSekolah->count() > 0)
        <div class="section-title">Ringkasan Per Sekolah</div>
        <table class="data-table">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Sekolah</th>
                    <th>Total Guru</th>
                    <th>Rata-rata Nilai</th>
                    <th>Sangat Baik</th>
                    <th>Baik</th>
                    <th>Cukup</th>
                    <th>Perlu Pembinaan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasilPerSekolah as $index => $sekolahData)
                    <tr>
                        <td class="center">{{ $index + 1 }}</td>
                        <td>{{ $sekolahData['sekolah_nama'] }}</td>
                        <td class="center">{{ $sekolahData['total_guru'] }}</td>
                        <td class="center"><strong>{{ number_format($sekolahData['average_nilai'], 2) }}</strong></td>
                        <td class="center">{{ $sekolahData['sangat_baik'] }}</td>
                        <td class="center">{{ $sekolahData['baik'] }}</td>
                        <td class="center">{{ $sekolahData['cukup'] }}</td>
                        <td class="center">{{ $sekolahData['perlu_pembinaan'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif

    <!-- Signature Section -->
    <div class="signature-section">
        <div class="signature-box">
            <p>{{ date('d F Y') }}</p>
            <p>Super Admin,</p>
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
