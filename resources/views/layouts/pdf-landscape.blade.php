<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title ?? 'Laporan' }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 9pt;
            line-height: 1.3;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 15px;
            padding-bottom: 8px;
            border-bottom: 3px solid #1e40af;
        }

        .header h1 {
            font-size: 14pt;
            font-weight: bold;
            color: #1e40af;
            margin-bottom: 4px;
        }

        .header h2 {
            font-size: 12pt;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .header p {
            font-size: 8pt;
            color: #666;
        }

        .info-box {
            background-color: #f3f4f6;
            padding: 8px;
            margin-bottom: 12px;
            border-radius: 4px;
        }

        .info-box table {
            width: 100%;
        }

        .info-box td {
            padding: 2px 5px;
            font-size: 8pt;
        }

        .info-box td:first-child {
            width: 120px;
            font-weight: bold;
        }

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }

        table.data-table th {
            background-color: #1e40af;
            color: white;
            padding: 6px 4px;
            text-align: left;
            font-weight: bold;
            font-size: 8pt;
        }

        table.data-table td {
            padding: 4px;
            border-bottom: 1px solid #e5e7eb;
            font-size: 8pt;
        }

        table.data-table tr:nth-child(even) {
            background-color: #f9fafb;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .font-bold {
            font-weight: bold;
        }

        .text-sm {
            font-size: 7pt;
        }

        .mb-2 {
            margin-bottom: 8px;
        }

        .mt-2 {
            margin-top: 8px;
        }

        .signature-section {
            margin-top: 30px;
            page-break-inside: avoid;
        }

        .signature-box {
            display: inline-block;
            width: 45%;
            text-align: center;
            vertical-align: top;
        }

        .signature-box.right {
            float: right;
        }

        .signature-line {
            margin-top: 50px;
            border-top: 1px solid #333;
            padding-top: 5px;
            font-size: 8pt;
        }

        .footer {
            position: fixed;
            bottom: 0;
            width: 100%;
            text-align: center;
            font-size: 7pt;
            color: #666;
            padding-top: 8px;
            border-top: 1px solid #e5e7eb;
        }

        .page-number:after {
            content: counter(page);
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 3px;
            font-size: 7pt;
            font-weight: bold;
        }

        .badge-success {
            background-color: #d1fae5;
            color: #065f46;
        }

        .badge-warning {
            background-color: #fef3c7;
            color: #92400e;
        }

        .badge-danger {
            background-color: #fee2e2;
            color: #991b1b;
        }

        .badge-info {
            background-color: #dbeafe;
            color: #1e40af;
        }

        @page {
            size: landscape;
            margin: 15mm 10mm;
        }
    </style>
</head>
<body>
    @yield('content')

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d/m/Y H:i') }} | Halaman <span class="page-number"></span></p>
    </div>
</body>
</html>
