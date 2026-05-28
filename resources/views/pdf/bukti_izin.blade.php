<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Bukti Izin Keluar - LEN-EXIT</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            background: white;
            padding: 0;
            margin: 0;
        }
        .certificate {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 30px;
            box-shadow: none;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            padding-bottom: 12px;
            border-bottom: 2px solid #1A2B6D;
        }
        .logo {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 8px;
        }
        .logo-img {
            width: auto;
            height: 70px;
            object-fit: contain;
        }
        .logo-text h1 {
            font-size: 24px;
            font-weight: bold;
            color: #1A2B6D;
            letter-spacing: 1px;
            margin: 0;
        }
        .logo-text p {
            font-size: 11px;
            color: #1A2B6D;
            letter-spacing: 0.5px;
            margin: 2px 0 0;
        }
        .title {
            text-align: center;
            margin: 15px 0;
        }
        .title h2 {
            font-size: 18px;
            color: #E31E24;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 4px;
        }
        .title h3 {
            font-size: 11px;
            color: #1A2B6D;
            font-weight: normal;
        }
        .info-table {
            width: 100%;
            margin: 20px 0;
            border-collapse: collapse;
        }
        .info-table tr {
            border-bottom: 1px solid #ddd;
        }
        .info-table td {
            padding: 8px 6px;
            font-size: 12px;
        }
        .info-table td:first-child {
            width: 30%;
            font-weight: bold;
            color: #1A2B6D;
        }
        .kode-unik {
            text-align: center;
            margin: 20px 0;
            padding: 10px;
            background: #f8f9fa;
        }
        .kode-unik .label {
            font-size: 9px;
            color: #6c757d;
            letter-spacing: 1px;
        }
        .kode-unik .code {
            font-family: 'Courier New', monospace;
            font-size: 16px;
            font-weight: bold;
            letter-spacing: 2px;
            color: #E31E24;
            margin-top: 4px;
        }
        .signature {
            display: flex;
            justify-content: space-between;
            margin: 25px 0 15px;
            gap: 30px;
        }
        .signature-item {
            text-align: center;
            flex: 1;
        }
        .signature-line {
            margin: 0 auto 6px;
            width: 100%;
            border-top: 1px solid #1A2B6D;
        }
        .signature-name {
            font-weight: bold;
            color: #1A2B6D;
            font-size: 12px;
        }
        .signature-title {
            font-size: 9px;
            color: #1A2B6D;
            font-weight: normal;
            margin-top: 2px;
        }
        .signature-role {
            font-size: 9px;
            color: #6c757d;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-top: 2px;
        }
        .stamp {
            text-align: center;
            margin-top: 15px;
            padding-top: 10px;
            border-top: 1px solid #eee;
            font-size: 9px;
            color: #1A2B6D;
        }
        .footer {
            text-align: center;
            font-size: 8px;
            color: #adb5bd;
            padding-top: 10px;
            margin-top: 10px;
            border-top: 1px solid #eee;
        }
        @media print {
            body {
                background: white;
                padding: 0;
                margin: 0;
            }
            .certificate {
                box-shadow: none;
            }
        }
        @media (max-width: 600px) {
            .certificate { padding: 20px; }
            .logo-img { height: 50px; }
            .logo-text h1 { font-size: 18px; }
            .title h2 { font-size: 14px; }
        }
    </style>
</head>
<body>
    <div class="certificate">
        <div class="header">
            <div class="logo">
                <img src="{{ public_path('images/logo.png') }}" alt="PT LEN Industri" class="logo-img">
                <div class="logo-text">
                    <h1>PT LEN INDUSTRI (PERSERO)</h1>
                    <p>The Top 50 Global Defence Company</p>
                </div>
            </div>
        </div>

        <div class="title">
            <h2>BUKTI IZIN KELUAR SEMENTARA</h2>
            <h3>Sistem Informasi Izin Keluar Magang (LEN-EXIT)</h3>
        </div>

        <table class="info-table">
            <tr>
                <td>Nama Peserta</td>
                <td><strong>{{ $permit->user->name }}</strong></td>
            </tr>
            <tr>
                <td>Nomor Absensi</td>
                <td><strong>{{ $permit->user->nomor_absensi ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td>Instansi / Universitas</td>
                <td><strong>{{ $permit->user->instansi ?? '-' }}</strong></td>
            </tr>
            <tr>
                <td>Tanggal Izin</td>
                <td>{{ \Carbon\Carbon::parse($permit->tanggal)->translatedFormat('l, d F Y') }}</td>
            </tr>
            <tr>
                <td>Jam Keluar</td>
                <td>{{ \Carbon\Carbon::parse($permit->jam_keluar)->format('H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Jam Kembali</td>
                <td>{{ \Carbon\Carbon::parse($permit->jam_kembali)->format('H:i') }} WIB</td>
            </tr>
            <tr>
                <td>Keperluan</td>
                <td>{{ $permit->keperluan }}</td>
            </tr>
        </table>

        <div class="kode-unik">
            <div class="label">KODE VERIFIKASI</div>
            <div class="code">{{ $permit->kode_unik }}</div>
        </div>

        <div class="signature">
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $permit->mentorApprover->name ?? '-' }}</div>
                <div class="signature-title">Menyetujui,</div>
                <div class="signature-role">MENTOR</div>
            </div>
            <div class="signature-item">
                <div class="signature-line"></div>
                <div class="signature-name">{{ $permit->hcsApprover->name ?? '-' }}</div>
                <div class="signature-title">Menyetujui dan Mengetahui,</div>
                <div class="signature-role">HUMAN CAPITAL & SYSTEM (HCS)</div>
            </div>
        </div>

        <div class="stamp">
            ✓ Dokumen ini sah dan dapat diverifikasi oleh Satpam melalui kode unik
        </div>

        <div class="footer">
            Dicetak pada: {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y - H:i') }} WIB<br>
            LEN-EXIT &copy; {{ date('Y') }} PT Len Industri (Persero)
        </div>
    </div>
</body>
</html>