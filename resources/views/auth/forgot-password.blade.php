<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LEN-EXIT - LUPA PASSWORD</title>
    <link href="https://fonts.googleapis.com/css2?family=Barlow:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Barlow', sans-serif;
            background: linear-gradient(135deg, #0F1A42 0%, #1A2B6D 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }

        .card {
            max-width: 450px;
            width: 100%;
            background: #FFFFFF;
            border-radius: 20px;
            padding: 2rem;
            box-shadow: 0 25px 45px rgba(0, 0, 0, 0.2);
            animation: fadeIn 0.4s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            width: 65px;
            display: block;
            margin: 0 auto 1rem;
        }

        .title {
            text-align: center;
            margin-bottom: 1.75rem;
        }

        .title h2 {
            font-size: 1.65rem;
            font-weight: 700;
            color: #0F1A42;
            letter-spacing: -0.3px;
        }

        .title h2 span {
            color: #E31E24;
        }

        .title p {
            font-size: 0.85rem;
            color: #6C757D;
            margin-top: 6px;
        }

        .info-box {
            background: #EFF6FF;
            padding: 1rem 1.2rem;
            border-radius: 12px;
            border-left: 4px solid #E31E24;
            margin-bottom: 1.5rem;
        }

        .info-box p {
            font-size: 0.85rem;
            color: #1E293B;
            line-height: 1.5;
        }

        .contact-box {
            background: #FFFFFF;
            border: 1px solid #E9ECEF;
            border-radius: 14px;
            padding: 0.2rem 0;
            margin-bottom: 1.75rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            gap: 0.9rem;
            padding: 0.9rem 1.2rem;
            border-bottom: 1px solid #F0F0F0;
        }

        .contact-item:last-child {
            border-bottom: none;
        }

        .contact-icon {
            width: 36px;
            height: 36px;
            background: #F8F9FA;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
        }

        .contact-detail {
            flex: 1;
        }

        .contact-detail .label {
            font-size: 0.7rem;
            font-weight: 600;
            color: #6C757D;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .contact-detail .value {
            font-size: 0.9rem;
            font-weight: 500;
            color: #1E293B;
            margin-top: 2px;
        }

        .btn-back {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            padding: 12px;
            background: #E31E24;
            color: white;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            border-radius: 12px;
            text-decoration: none;
            text-align: center;
            transition: all 0.2s ease;
        }

        .btn-back:hover {
            background: #B71C20;
            transform: translateY(-1px);
        }

        .footer {
            text-align: center;
            font-size: 0.7rem;
            color: #ADB5BD;
            margin-top: 1.5rem;
            padding-top: 1rem;
            border-top: 1px solid #E9ECEF;
        }

        @media (max-width: 480px) {
            .card {
                padding: 1.5rem;
            }
            .title h2 {
                font-size: 1.4rem;
            }
            .contact-item {
                padding: 0.7rem 1rem;
                gap: 0.7rem;
            }
            .contact-icon {
                width: 32px;
                height: 32px;
                font-size: 0.9rem;
            }
            .contact-detail .value {
                font-size: 0.85rem;
            }
        }
    </style>
</head>
<body>
    <div class="card">
        <img src="{{ asset('images/logo.png') }}" alt="PT Len Industri" class="logo">

        <div class="title">
            <h2>Lupa <span>Password</span>?</h2>
            <p>Silakan hubungi tim HCS untuk bantuan</p>
        </div>

        <div class="info-box">
            <p>🔐 Untuk menjaga keamanan data, reset password tidak dapat dilakukan secara online. Segera hubungi Human Capital & System (HCS) PT Len Industri.</p>
        </div>

        <div class="contact-box">
            <div class="contact-item">
                <div class="contact-icon">📞</div>
                <div class="contact-detail">
                    <div class="label">Telepon Kantor</div>
                    <div class="value">(022) 1234 5678</div>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">✉️</div>
                <div class="contact-detail">
                    <div class="label">Email Resmi HCS</div>
                    <div class="value">hcs@lenindustri.co.id</div>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">💬</div>
                <div class="contact-detail">
                    <div class="label">WhatsApp</div>
                    <div class="value">+62 812 3456 7890</div>
                </div>
            </div>
            <div class="contact-item">
                <div class="contact-icon">🏢</div>
                <div class="contact-detail">
                    <div class="label">Ruang HCS</div>
                    <div class="value">Gedung C PT Len Industri, Lantai 1</div>
                </div>
            </div>
        </div>

        <a href="{{ route('login') }}" class="btn-back">
            ← Kembali ke Halaman Login
        </a>

        <div class="footer">
            &copy; {{ date('Y') }} PT LEN Industri (Persero) - LEN-EXIT<br>
                Sistem Informasi Izin Keluar Sementara Peserta Magang
        </div>
    </div>
</body>
</html>