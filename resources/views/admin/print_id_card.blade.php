<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ID Card - {{ $user->name }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .id-card {
            width: 54mm; /* Standard ID Card width */
            height: 86mm; /* Standard ID Card height */
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            overflow: hidden;
            position: relative;
            text-align: center;
            display: flex;
            flex-direction: column;
            border: 1px solid #cbd5e1;
        }
        .header {
            background-color: #060F1F;
            color: #FFFFFF;
            padding: 10px;
            font-size: 13px;
            font-weight: 800;
            letter-spacing: 0.05em;
            border-bottom: 3px solid #D5A43A;
        }
        .photo-area {
            margin-top: 15px;
            margin-bottom: 10px;
        }
        .photo {
            width: 60px;
            height: 60px;
            background-color: #F5F3ED;
            border-radius: 50%;
            margin: 0 auto;
            border: 2px solid #D5A43A;
        }
        .name {
            font-size: 14px;
            font-weight: bold;
            color: #0A1E39;
            margin: 5px 0;
            padding: 0 10px;
        }
        .nis {
            font-size: 12px;
            color: #64748b;
            margin-bottom: 10px;
        }
        .qr-code {
            margin: auto;
        }
        .qr-code img {
            width: 80px;
            height: 80px;
        }
        .footer {
            background-color: #f8fafc;
            border-top: 1px solid #e2e8f0;
            padding: 5px;
            font-size: 10px;
            color: #64748b;
        }
        @media print {
            body {
                background: white;
            }
            .id-card {
                box-shadow: none;
                -webkit-print-color-adjust: exact;
            }
            .no-print {
                display: none;
            }
        }
        .btn-print {
            position: fixed;
            top: 20px;
            right: 20px;
            background: #0A1E39;
            color: #FFFFFF;
            border: 2px solid #D5A43A;
            padding: 10px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <button class="btn-print no-print" onclick="window.print()">Cetak ID Card</button>

    <div class="id-card">
        <div class="header">KARTU PELAJAR</div>
        <div class="photo-area">
            <div class="photo"></div> <!-- Placeholder for photo -->
        </div>
        <div class="name">{{ $user->name }}</div>
        <div class="nis">NIS: {{ $user->id_siswa }}<br>Kelas: {{ $user->kelas ? $user->kelas->nama_kelas : '-' }}</div>
        
        <div class="qr-code">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($user->id_siswa) }}" alt="QR Code">
        </div>

        <div class="footer">
            Tunjukkan kode ini saat absensi
        </div>
    </div>
</body>
</html>
