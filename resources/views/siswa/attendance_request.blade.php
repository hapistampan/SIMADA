@extends('layouts.app')
@section('title', 'Ajukan Izin / Sakit')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Ajukan Izin / Sakit</h2>
    <p style="color: var(--text-muted); font-size: 0.875rem;">Harap lengkapi form di bawah ini dan unggah bukti pendukung (misalnya surat dokter).</p>
</div>

<div class="card" style="max-width: 600px;">
    <form action="{{ route('siswa.attendance.store_request') }}" method="POST" enctype="multipart/form-data">
        @csrf
        
        <div class="form-group mb-4">
            <label class="form-label" for="status" style="font-weight: 600; margin-bottom: 0.5rem; display: block;">Status Ketidakhadiran <span style="color: var(--danger);">*</span></label>
            <select name="status" id="status" class="form-input" required style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border);">
                <option value="">-- Pilih Status --</option>
                <option value="izin" {{ old('status') == 'izin' ? 'selected' : '' }}>Izin</option>
                <option value="sakit" {{ old('status') == 'sakit' ? 'selected' : '' }}>Sakit</option>
            </select>
        </div>

        <div class="form-group mb-4">
            <label class="form-label" for="keterangan" style="font-weight: 600; margin-bottom: 0.5rem; display: block;">Keterangan / Alasan <span style="color: var(--danger);">*</span></label>
            <textarea name="keterangan" id="keterangan" rows="4" class="form-input" required placeholder="Tuliskan alasan lengkap ketidakhadiran Anda..." style="width: 100%; padding: 0.75rem; border-radius: 0.5rem; border: 1px solid var(--border); resize: vertical;">{{ old('keterangan') }}</textarea>
        </div>

        <div class="form-group mb-6">
            <label class="form-label" for="bukti_gambar" style="font-weight: 600; margin-bottom: 0.5rem; display: block;">Bukti Foto (Maks 2MB) <span style="color: var(--danger);">*</span></label>
            <div style="display: flex; gap: 0.65rem; align-items: center; flex-wrap: wrap;">
                <input type="file" name="bukti_gambar" id="bukti_gambar" class="form-input" accept="image/jpeg,image/png,image/webp" required style="flex: 1; min-width: 220px; padding: 0.5rem; border-radius: 0.5rem; border: 1px dashed var(--royal-gold); background: var(--gold-subtle);">
                <button type="button" id="btnScanLetterAi" onclick="verifyLetterWithAi()" class="btn btn-gold" style="white-space: nowrap; display: inline-flex; align-items: center; gap: 0.35rem;">
                    <i class='bx bx-scan'></i> Cek &amp; Isi AI
                </button>
            </div>
            <div id="aiLetterStatus" style="display: none; margin-top: 0.6rem; padding: 0.65rem 0.9rem; border-radius: 0.5rem; font-size: 0.825rem;"></div>
            <small style="color: var(--text-muted); display: block; margin-top: 0.5rem;">Format didukung: JPG, PNG, WEBP. Klik <strong>Cek &amp; Isi AI</strong> untuk merangkum surat dokter/izin otomatis.</small>
        </div>

        <div style="display: flex; gap: 1rem;">
            <button type="submit" class="btn" style="background-color: var(--primary); color: white; padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; flex: 1;">
                Kirim Pengajuan
            </button>
            <a href="{{ route('siswa.attendance') }}" class="btn" style="background-color: var(--surface); color: var(--text-primary); padding: 0.75rem 1.5rem; border-radius: 0.5rem; font-weight: 600; border: 1px solid var(--border); text-decoration: none; text-align: center;">
                Batal
            </a>
        </div>
    </form>
</div>

<script>
    async function verifyLetterWithAi() {
        const fileInput = document.getElementById('bukti_gambar');
        const statusBox = document.getElementById('aiLetterStatus');
        const btn = document.getElementById('btnScanLetterAi');

        if (!fileInput.files || fileInput.files.length === 0) {
            statusBox.style.display = 'block';
            statusBox.style.background = 'var(--gold-subtle)';
            statusBox.style.color = 'var(--royal-gold-hover)';
            statusBox.style.border = '1px solid var(--gold-border)';
            statusBox.textContent = 'Pilih foto surat dokter/izin terlebih dahulu sebelum dicek AI.';
            return;
        }

        const formData = new FormData();
        formData.append('bukti_gambar', fileInput.files[0]);

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Memeriksa...";
        statusBox.style.display = 'block';
        statusBox.style.background = 'var(--navy-subtle)';
        statusBox.style.color = 'var(--primary-navy)';
        statusBox.style.border = '1px solid rgba(10,30,57,0.16)';
        statusBox.textContent = 'Asisten AI sedang memeriksa kelengkapan dokumen...';

        try {
            const res = await fetch("{{ route('ai.ocr.attendance_letter') }}", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: formData
            });
            const payload = await res.json();

            if (res.ok && payload.success && payload.data) {
                const d = payload.data;
                if (d.suggested_status) {
                    document.getElementById('status').value = d.suggested_status;
                }
                if (d.ringkasan_keterangan) {
                    document.getElementById('keterangan').value = d.ringkasan_keterangan;
                }
                statusBox.style.background = d.is_valid_document ? 'var(--success-subtle)' : 'var(--gold-subtle)';
                statusBox.style.color = d.is_valid_document ? 'var(--success)' : 'var(--royal-gold-hover)';
                statusBox.style.border = d.is_valid_document ? '1px solid var(--success-border)' : '1px solid var(--gold-border)';
                statusBox.textContent = (d.is_valid_document ? 'Dokumen valid terdeteksi: ' : 'Peringatan: ') + (d.catatan_verifikasi || 'Silakan periksa kembali alasan sebelum mengirim.');
            } else {
                statusBox.style.background = 'var(--danger-subtle)';
                statusBox.style.color = 'var(--danger)';
                statusBox.style.border = '1px solid var(--danger-border)';
                statusBox.textContent = payload.message || 'Gagal membaca dokumen dengan AI.';
            }
        } catch (err) {
            statusBox.style.background = 'var(--danger-subtle)';
            statusBox.style.color = 'var(--danger)';
            statusBox.style.border = '1px solid var(--danger-border)';
            statusBox.textContent = 'Terjadi gangguan jaringan saat memeriksa dokumen.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-scan'></i> Cek & Isi AI";
        }
    }
</script>
@endsection
