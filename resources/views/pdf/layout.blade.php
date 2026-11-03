<!DOCTYPE html>
<html lang="id">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $title ?? 'Dokumen SiKAT' }}</title>
    <style>
        @page {
            margin: 1.2cm 1.5cm 1.5cm 1.5cm;
        }
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            color: #1e293b;
            font-size: 10pt;
            line-height: 1.4;
        }
        .header-kop {
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 6px;
            margin-bottom: 15px;
        }
        .kop-instansi {
            font-size: 13pt;
            font-weight: bold;
            color: #0b1730;
            letter-spacing: 0.5px;
            margin: 0;
            padding: 0;
            text-transform: uppercase;
        }
        .kop-kabupaten {
            font-size: 13pt;
            font-weight: bold;
            color: #0b1730;
            margin: 0;
            padding: 0;
            text-transform: uppercase;
        }
        .kop-alamat {
            font-size: 8pt;
            color: #475569;
            margin-top: 3px;
        }
        .doc-title {
            text-align: center;
            font-size: 12pt;
            font-weight: bold;
            color: #0f172a;
            text-transform: uppercase;
            margin-bottom: 3px;
        }
        .doc-subtitle {
            text-align: center;
            font-size: 9.5pt;
            color: #475569;
            margin-bottom: 16px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 12px;
        }
        .table-data th, .table-data td {
            border: 1px solid #cbd5e1;
            padding: 6px 8px;
            font-size: 9pt;
            vertical-align: top;
        }
        .table-data th {
            background-color: #f1f5f9;
            color: #0f172a;
            font-weight: bold;
            text-align: center;
        }
        .table-striped tr:nth-child(even) td {
            background-color: #f8fafc;
        }
        .table-clean th, .table-clean td {
            border: none;
            padding: 3px 4px;
            font-size: 9.5pt;
            vertical-align: top;
        }
        .badge {
            display: inline-block;
            padding: 2px 6px;
            font-size: 7.5pt;
            font-weight: bold;
            border-radius: 4px;
            text-transform: uppercase;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .text-bold { font-weight: bold; }
        .text-muted { color: #64748b; }
        .signature-box {
            margin-top: 25px;
            page-break-inside: avoid;
        }
        .signature-cell {
            text-align: center;
            font-size: 9.5pt;
            vertical-align: top;
            width: 45%;
        }
        .signature-space {
            height: 60px;
        }
        .footer-note {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            font-size: 7.5pt;
            color: #94a3b8;
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
            display: flex;
            justify-content: space-between;
        }
        .page-break {
            page-break-after: always;
        }
    </style>
    @yield('styles')
</head>
<body>
    @unless($hideKop ?? false)
        <div class="header-kop">
            <div class="kop-instansi">Badan Pusat Statistik</div>
            <div class="kop-kabupaten">Kabupaten Cirebon</div>
            <div class="kop-alamat">
                Jl. Sunan Kalijaga No. 8, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611<br>
                Telepon: (0231) 321142 | Pos-el: bps3209@bps.go.id | Laman: cirebonkab.bps.go.id
            </div>
        </div>
    @endunless

    @yield('content')

    @unless($hideFooter ?? false)
        <div class="footer-note">
            <span>SiKAT — Sistem Informasi Kalender Aktivitas Terpadu (BPS Kab. Cirebon)</span>
            <span style="float: right;">Dicetak: {{ now()->translatedFormat('d F Y H:i') }} WIB</span>
        </div>
    @endunless
</body>
</html>
