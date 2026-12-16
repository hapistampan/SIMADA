@extends('layouts.app')
@section('title', 'Scan QR Absensi')

@section('content')
<style>
    /* Modern Scanner Dashboard Styles */
    .scan-dashboard-container {
        max-width: 700px;
        margin: 0 auto;
        padding: 1rem;
        perspective: 1000px;
    }

    .glass-wrapper {
        position: relative;
        padding: 2.5rem;
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 1.5rem;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.05), 0 0 0 1px rgba(0,0,0,0.02);
        z-index: 1;
        overflow: hidden;
        animation: cardEntrance 0.6s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        transform: translateY(20px);
        opacity: 0;
    }

    [data-theme="dark"] .glass-wrapper {
        background: rgba(30, 41, 59, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.08);
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
    }

    /* Ambient Glow Background */
    .glass-wrapper::before {
        content: '';
        position: absolute;
        top: -50%;
        left: -50%;
        width: 200%;
        height: 200%;
        background: radial-gradient(circle, rgba(213, 164, 58, 0.12) 0%, rgba(255, 255, 255, 0) 60%);
        z-index: -1;
        animation: ambientRotate 15s linear infinite;
    }

    [data-theme="dark"] .glass-wrapper::before {
        background: radial-gradient(circle, rgba(213, 164, 58, 0.08) 0%, rgba(10, 30, 57, 0) 60%);
    }

    .modern-header {
        text-align: center;
        margin-bottom: 2.5rem;
        position: relative;
    }

    .modern-header .icon-wrapper {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 56px;
        height: 56px;
        background: var(--primary);
        color: white;
        border-radius: 0.5rem;
        font-size: 1.75rem;
        margin-bottom: 0.75rem;
    }

    .modern-header h2 {
        font-size: 1.75rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.35rem;
        letter-spacing: -0.02em;
    }

    .modern-header p {
        color: var(--text-muted);
        font-size: 0.95rem;
        max-width: 80%;
        margin: 0 auto;
        line-height: 1.5;
    }

    /* Customizing html5-qrcode elements */
    .scanner-viewport-container {
        position: relative;
        border-radius: 0.75rem;
        overflow: hidden;
        background: #000;
        box-shadow: var(--shadow-md);
        margin: 0 auto 1.5rem auto;
        border: 2px solid var(--border);
    }

    #reader {
        width: 100%;
        border: none !important;
    }

    #reader__scan_region {
        background: #000;
        position: relative;
    }

    #reader video {
        object-fit: cover !important;
        border-radius: 0.5rem;
    }

    /* Custom Scanner Line */
    .custom-scanner-line {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 3px;
        background: #10b981;
        box-shadow: 0 0 10px #10b981;
        animation: scanline 2.5s cubic-bezier(0.4, 0, 0.2, 1) infinite;
        z-index: 5;
        pointer-events: none;
    }

    #reader button {
        background: var(--primary) !important;
        color: white !important;
        padding: 0.65rem 1.25rem !important;
        border-radius: 0.5rem !important;
        font-weight: 600 !important;
        font-family: inherit !important;
        border: none !important;
        cursor: pointer !important;
        margin: 1.5rem auto !important;
        transition: all 0.2s ease !important;
        box-shadow: var(--shadow-sm) !important;
    }

    #reader button:hover {
        transform: translateY(-2px) !important;
        box-shadow: 0 12px 20px -3px rgba(213, 164, 58, 0.35) !important;
    }

    #reader select {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        border: 1px solid var(--border);
        margin-bottom: 1.5rem;
        width: 90%;
        background: var(--surface);
        color: var(--text-main);
        font-family: inherit;
        font-size: 0.95rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    
    #reader select:focus {
        outline: none;
        border-color: var(--royal-gold);
        box-shadow: 0 0 0 3px rgba(213, 164, 58, 0.18);
    }

    #reader a {
        color: var(--royal-gold-hover);
        text-decoration: none;
        font-weight: 600;
        font-size: 0.9rem;
        display: inline-block;
        margin-top: 0.5rem;
        transition: all 0.2s ease;
    }
    
    #reader a:hover {
        color: var(--royal-gold);
    }

    /* Elegant Status Alerts */
    .status-alert {
        width: 100%;
        padding: 1.25rem;
        border-radius: 1rem;
        margin-top: 1.5rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        font-weight: 600;
        font-size: 1.05rem;
        backdrop-filter: blur(10px);
        transform-origin: top;
        animation: alertPop 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
    }

    .status-alert i {
        font-size: 1.75rem;
    }

    .status-alert.processing {
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
    }

    .status-alert.success {
        background: rgba(16, 185, 129, 0.08);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.2);
    }

    [data-theme="dark"] .status-alert.success {
        color: #34d399;
    }

    .status-alert.error {
        background: rgba(239, 68, 68, 0.08);
        color: #e11d48;
        border: 1px solid rgba(239, 68, 68, 0.2);
    }
    
    [data-theme="dark"] .status-alert.error {
        color: #f87171;
    }

    /* Modern Student Card */
    .student-info-card {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 1.25rem;
        padding: 1.75rem;
        margin-top: 1.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.05);
        animation: slideUpFade 0.5s cubic-bezier(0.2, 0.8, 0.2, 1) forwards;
        transform: translateY(20px);
        opacity: 0;
    }

    .student-info-header {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
        padding-bottom: 1.25rem;
        border-bottom: 1px dashed var(--border);
    }

    .student-avatar {
        width: 60px;
        height: 60px;
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        position: relative;
    }
    
    .student-avatar::after {
        content: '';
        position: absolute;
        bottom: -2px;
        right: -2px;
        width: 16px;
        height: 16px;
        background: #10b981;
        border: 2px solid var(--surface);
        border-radius: 50%;
    }

    .student-details h3 {
        font-size: 1.25rem;
        font-weight: 800;
        color: var(--text-main);
        margin-bottom: 0.35rem;
        letter-spacing: -0.01em;
    }

    .student-meta {
        display: flex;
        gap: 1rem;
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .student-meta span {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        background: var(--background);
        padding: 0.25rem 0.6rem;
        border-radius: 0.5rem;
        font-weight: 600;
    }

    .action-buttons {
        display: flex;
        gap: 1rem;
    }

    .btn-action {
        flex: 1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.5rem;
        padding: 0.875rem 1rem;
        border-radius: 0.875rem;
        font-weight: 600;
        font-size: 1rem;
        text-decoration: none;
        transition: all 0.2s ease;
        border: none;
        cursor: pointer;
    }

    .btn-action i {
        font-size: 1.25rem;
    }

    .btn-action.primary {
        background: var(--primary);
        color: white;
        box-shadow: var(--shadow-sm);
    }

    .btn-action.primary:hover {
        background: #172554;
    }

    .btn-action.secondary {
        background: var(--background);
        color: var(--text-main);
        border: 1px solid var(--border);
    }

    .btn-action.secondary:hover {
        background: var(--border);
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.05);
    }

    /* Fancy Upload Button */
    .upload-btn-wrapper {
        margin-top: 1.5rem;
        width: 100%;
        display: flex;
        justify-content: center;
    }

    .btn-upload {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.75rem;
        padding: 0.875rem 1.5rem;
        width: 100%;
        border-radius: 0.875rem;
        font-weight: 600;
        font-size: 1rem;
        color: var(--text-main);
        background: var(--surface);
        border: 1px dashed var(--border);
        cursor: pointer;
        transition: all 0.3s ease;
    }

    .btn-upload:hover {
        border-color: var(--primary);
        color: var(--primary);
        background: rgba(99, 102, 241, 0.05);
    }

    /* Keyframes */
    @keyframes ambientRotate {
        from { transform: rotate(0deg); }
        to { transform: rotate(360deg); }
    }

    @keyframes cardEntrance {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes scanline {
        0% { top: 0; opacity: 0; }
        10% { opacity: 1; }
        90% { opacity: 1; }
        100% { top: 100%; opacity: 0; }
    }

    @keyframes alertPop {
        0% { opacity: 0; transform: scale(0.95); }
        50% { transform: scale(1.02); }
        100% { opacity: 1; transform: scale(1); }
    }

    @keyframes slideUpFade {
        to { opacity: 1; transform: translateY(0); }
    }

</style>

<div class="scan-dashboard-container">
    <div class="glass-wrapper">
        <div class="modern-header">
            <div class="icon-wrapper">
                <i class='bx bx-scan'></i>
            </div>
            <h2>Pindai QR / Barcode</h2>
            <p>Arahkan kamera ke ID Card siswa atau unggah gambar untuk mencatat kehadiran dengan cepat dan presisi.</p>
        </div>

        <div class="scanner-viewport-container">
            <div id="reader"></div>
            <!-- Animated scanner line that stays on top -->
            <div class="custom-scanner-line" id="scanner-line"></div>
        </div>
        
        <!-- Upload Image Button -->
        <div class="upload-btn-wrapper">
            <input type="file" id="qr-upload" accept="image/*" class="hidden" style="display: none;" onchange="handleImageUpload(event)">
            <button onclick="document.getElementById('qr-upload').click()" class="btn-upload">
                <i class='bx bx-image-add' style="font-size: 1.4rem;"></i> Pindai dari Galeri / Gambar
            </button>
        </div>
        <div id="hidden-reader" style="display: none;"></div>

        <!-- Status Messages -->
        <div id="result-message" class="status-alert hidden" style="display: none;"></div>

        <!-- Student Details & Actions -->
        <div id="student-actions" class="student-info-card hidden" style="display: none;">
            <div class="student-info-header">
                <div class="student-avatar">
                    <i class='bx bx-user'></i>
                </div>
                <div class="student-details">
                    <h3 id="student-name">Nama Siswa</h3>
                    <div class="student-meta">
                        <span><i class='bx bx-id-card'></i> <span id="student-nis">NIS</span></span>
                        <span><i class='bx bx-buildings'></i> <span id="student-class">Kelas</span></span>
                    </div>
                </div>
            </div>
            
            <div class="action-buttons">
                <button onclick="resetScanner()" class="btn-action secondary">
                    <i class='bx bx-refresh'></i> Pindai Lagi
                </button>
                <a href="#" id="btn-input-nilai" class="btn-action primary">
                    <i class='bx bx-edit-alt'></i> Input Nilai
                </a>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode"></script>
<script>
    let html5QrcodeScanner;
    let lastResult = null;
    let isProcessing = false;

    document.addEventListener("DOMContentLoaded", function() {
        startScanner();
    });

    function startScanner() {
        if(html5QrcodeScanner) {
            html5QrcodeScanner.clear();
        }
        
        document.getElementById('student-actions').style.display = 'none';
        document.getElementById('result-message').style.display = 'none';
        document.getElementById('scanner-line').style.display = 'block';
        lastResult = null;
        isProcessing = false;

        html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", 
            { 
                fps: 15, 
                qrbox: {width: 250, height: 250}, 
                rememberLastUsedCamera: true,
                aspectRatio: 1.0
            }, 
            false
        );
        html5QrcodeScanner.render(onScanSuccess, onScanFailure);
    }

    function resetScanner() {
        startScanner();
    }

    function onScanSuccess(decodedText, decodedResult) {
        if (decodedText === lastResult || isProcessing) return;
        lastResult = decodedText;
        isProcessing = true;
        
        html5QrcodeScanner.clear();
        document.getElementById('scanner-line').style.display = 'none';

        const resultDiv = document.getElementById('result-message');
        resultDiv.className = 'status-alert processing';
        resultDiv.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memproses absensi...";
        resultDiv.style.display = 'flex';

        fetch("{{ route('guru.scan.store') }}", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({ qr_data: decodedText })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                setResultAlert('success', 'bx-check-circle', data.message);
                
                // Show student details
                document.getElementById('student-name').innerText = data.siswa.name;
                document.getElementById('student-nis').innerText = data.siswa.id_siswa;
                document.getElementById('student-class').innerText = data.siswa.kelas;
                
                // Set link for input nilai
                document.getElementById('btn-input-nilai').href = "{{ route('guru.input') }}?student_id=" + data.siswa.id;
                
                document.getElementById('student-actions').style.display = 'block';
            } else {
                setResultAlert('error', 'bx-x-circle', data.message);
                
                setTimeout(() => {
                    startScanner();
                }, 3500);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            setResultAlert('error', 'bx-error-circle', 'Terjadi kesalahan sistem saat menghubungi server.');
            
            setTimeout(() => {
                startScanner();
            }, 3500);
        });
    }

    function setResultAlert(type, iconClass, message) {
        const resultDiv = document.getElementById('result-message');
        resultDiv.className = 'status-alert ' + type;
        resultDiv.innerHTML = '';
        const icon = document.createElement('i');
        icon.className = 'bx ' + iconClass;
        const msgBox = document.createElement('div');
        msgBox.textContent = message || '';
        resultDiv.appendChild(icon);
        resultDiv.appendChild(msgBox);
        resultDiv.style.display = 'flex';
    }

    function onScanFailure(error) {
        // silently ignore failures during scan loop
    }

    function handleImageUpload(event) {
        if (event.target.files.length === 0) return;
        const file = event.target.files[0];

        // Tampilkan status memproses
        const resultDiv = document.getElementById('result-message');
        resultDiv.className = 'status-alert processing';
        resultDiv.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Membaca gambar...";
        resultDiv.style.display = 'flex';
        document.getElementById('scanner-line').style.display = 'none';

        const html5QrCode = new Html5Qrcode("hidden-reader");
        html5QrCode.scanFile(file, true)
            .then(decodedText => {
                // Berhasil membaca QR dari gambar
                document.getElementById('qr-upload').value = '';
                onScanSuccess(decodedText, null);
            })
            .catch(err => {
                // Gagal membaca QR
                document.getElementById('qr-upload').value = '';
                resultDiv.className = 'status-alert error';
                resultDiv.innerHTML = `<i class='bx bx-x-circle'></i> <div>Tidak ditemukan QR code yang valid pada gambar.</div>`;
                setTimeout(() => {
                    resultDiv.style.display = 'none';
                    if(!isProcessing && !lastResult) {
                        document.getElementById('scanner-line').style.display = 'block';
                    }
                }, 4000);
            });
    }
</script>
@endsection
