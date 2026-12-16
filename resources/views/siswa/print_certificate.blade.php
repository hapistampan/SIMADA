<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sertifikat - {{ $certificate->title ?: ($certificate->peringkat ? $certificate->peringkat . ' - ' . $certificate->tingkat_prestasi : 'Siswa Berprestasi') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Great+Vibes&family=Montserrat:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #e2e8f0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            font-family: 'Montserrat', sans-serif;
        }

        .certificate-wrapper {
            background-color: #fff;
            width: 1000px;
            height: 700px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            position: relative;
        }

        .certificate-container {
            border: 10px solid #0f766e;
            height: 100%;
            box-sizing: border-box;
            position: relative;
            padding: 40px;
            text-align: center;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%" opacity="0.05"><path d="M0,0 L100,100 M100,0 L0,100" stroke="%230f766e" stroke-width="2"/></svg>') center center;
            background-size: cover;
        }

        .certificate-container::before {
            content: '';
            position: absolute;
            top: 5px; left: 5px; right: 5px; bottom: 5px;
            border: 2px solid #0f766e;
            pointer-events: none;
        }

        .cert-header {
            margin-bottom: 30px;
        }

        .cert-header h1 {
            color: #0f766e;
            text-transform: uppercase;
            letter-spacing: 5px;
            font-size: 36px;
            margin: 0;
            margin-bottom: 5px;
        }

        .cert-header h3 {
            color: #475569;
            font-weight: 400;
            letter-spacing: 2px;
            margin: 0;
            font-size: 16px;
        }

        .cert-body {
            margin-top: 40px;
        }

        .cert-body p {
            color: #64748b;
            font-size: 18px;
            margin-bottom: 20px;
        }

        .cert-recipient {
            font-family: 'Great Vibes', cursive;
            font-size: 64px;
            color: #1e293b;
            margin: 10px 0;
            font-weight: normal;
        }

        .cert-reason {
            font-size: 20px;
            color: #334155;
            max-width: 700px;
            margin: 0 auto;
            line-height: 1.6;
        }

        .cert-title {
            font-size: 24px;
            font-weight: bold;
            color: #0f766e;
            margin-top: 20px;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .cert-footer {
            position: absolute;
            bottom: 60px;
            left: 60px;
            right: 60px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
        }

        .signature {
            text-align: center;
        }

        .signature-line {
            width: 200px;
            border-bottom: 1px solid #1e293b;
            margin-bottom: 10px;
            height: 40px;
            position: relative;
        }
        
        .signature-script {
            position: absolute;
            font-family: 'Great Vibes', cursive;
            font-size: 36px;
            color: #0f172a;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%) rotate(-5deg);
            white-space: nowrap;
        }

        .signature p {
            margin: 0;
            color: #475569;
            font-size: 14px;
            text-transform: uppercase;
        }

        .cert-seal {
            width: 120px;
            height: 120px;
            background: #0f766e;
            border-radius: 50%;
            position: absolute;
            bottom: 40px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: gold;
            font-weight: bold;
            text-align: center;
            font-size: 12px;
            border: 4px solid gold;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .cert-seal::before {
            content: '★';
            font-size: 48px;
            position: absolute;
            opacity: 0.2;
        }

        .cert-date {
            margin-bottom: 10px;
            color: #475569;
        }

        .code-watermark {
            position: absolute;
            top: 20px;
            right: 20px;
            font-family: monospace;
            color: #94a3b8;
            font-size: 12px;
        }

        @media print {
            body {
                background: none;
            }
            .certificate-wrapper {
                box-shadow: none;
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>

    <button onclick="window.print()" class="no-print" style="position: fixed; top: 20px; left: 20px; padding: 10px 20px; background: #0f766e; color: white; border: none; border-radius: 5px; cursor: pointer; font-family: 'Montserrat', sans-serif; font-weight: bold; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">
        🖨️ Cetak Sertifikat
    </button>

    <div class="certificate-wrapper">
        <div class="certificate-container">
            <div class="code-watermark">
                ID: {{ $certificate->certificate_code }}
            </div>

            <div class="cert-header">
                <h1>Sertifikat Penghargaan</h1>
                <h3>{{ strtoupper(config('school.identity.name')) }} - SISTEM INFORMASI TERPADU</h3>
            </div>

            <div class="cert-body">
                <p>Dengan bangga diberikan kepada:</p>
                <h2 class="cert-recipient">{{ $certificate->siswa?->name ?? '-' }}</h2>
                
                <p>Atas pencapaian dan dedikasinya dalam kategori <strong style="text-transform: uppercase;">{{ $certificate->type }}</strong>, sebagai:</p>
                
                <div class="cert-title">{{ $certificate->title ?: ($certificate->peringkat ? $certificate->peringkat . ' - ' . $certificate->tingkat_prestasi : ($certificate->tingkat_prestasi ?: 'Siswa Berprestasi')) }}</div>
                
                @if($certificate->description)
                <div class="cert-reason" style="margin-top: 15px; font-style: italic;">
                    "{{ $certificate->description }}"
                </div>
                @endif
            </div>

            <div class="cert-seal">
                SMK<br>DARUL AMAL<br>OFFICIAL
            </div>

            <div class="cert-footer">
                <div class="signature">
                    <div class="cert-date">Diterbitkan: {{ \Carbon\Carbon::parse($certificate->issued_at)->format('d F Y') }}</div>
                </div>
                
                <div class="signature">
                    <div class="signature-line">
                        <span class="signature-script">{{ $certificate->guru?->name ?? 'Pembina' }}</span>
                    </div>
                    <p>{{ $certificate->guru?->name ?? '-' }}</p>
                    <p style="font-size: 10px; margin-top: 2px;">Pembina / Guru Penilai</p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>
