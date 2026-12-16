@extends('layouts.app')
@section('title', 'QR Code Absensi')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="card max-w-md mx-auto text-center p-8" style="border-top: 4px solid var(--royal-gold);">
        <h2 class="text-2xl font-bold text-gray-800 mb-2">QR Code Absensi Hari Ini</h2>
        <p class="text-gray-600 mb-6">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
        
        <div class="flex justify-center mb-6">
            <img id="qr-image" src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&margin=15&data={{ urlencode($qrData) }}" alt="QR Code Absensi" class="border p-2 rounded shadow-sm" style="background: #FFFFFF;">
        </div>
        
        <div class="mb-6">
            <button onclick="downloadQR()" class="btn btn-gold" style="padding: 0.65rem 1.35rem;">
                <i class='bx bx-download'></i> Download Gambar QR
            </button>
        </div>

        <p class="text-sm text-gray-500 mb-6" style="line-height: 1.55;">Instruksi: Minta siswa untuk melakukan scan QR Code ini melalui menu 'Scan Absen'. Pastikan gambar QR terlihat jelas atau gunakan tombol download di atas.</p>

        <a href="{{ route(auth()->user()->role . '.attendance') }}" class="btn btn-secondary">
            <i class='bx bx-arrow-back'></i> Kembali ke Data Absensi
        </a>
    </div>
</div>

<script>
function downloadQR() {
    const imgUrl = document.getElementById('qr-image').src;
    fetch(imgUrl)
        .then(response => response.blob())
        .then(blob => {
            const blobUrl = window.URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = blobUrl;
            link.download = "QR-Absen-{{ date('Y-m-d') }}.png";
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
            window.URL.revokeObjectURL(blobUrl);
        })
        .catch(err => alert("Gagal mengunduh gambar. Silakan klik kanan pada gambar dan pilih 'Save Image As...'."));
}
</script>
@endsection
