@if(isset($earlyWarning))
<div class="card mb-6" style="border-left: 4px solid var(--royal-gold);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem; margin-bottom: 1rem;">
        <div>
            <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-shield-quarter' style="color: var(--royal-gold-hover);"></i> Early Warning &amp; Insight Sekolah Hari Ini
            </h4>
            <p style="margin: 0.25rem 0 0 0; font-size: 0.825rem; color: var(--text-muted);">
                Ringkasan otomatis berbasis data sekolah (diperbarui harian, 0 token API).
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
            <button type="button" onclick="openAiLetterModal()" class="btn btn-gold" style="font-size: 0.825rem;">
                <i class='bx bx-envelope'></i> Buat Surat Resmi (AI)
            </button>
            <button type="button" onclick="toggleAiChat('Ringkasan Early Warning & siswa butuh perhatian hari ini')" class="btn btn-secondary" style="font-size: 0.825rem;">
                <i class='bx bx-analyse'></i> Analisis Detail dengan AI
            </button>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0.85rem; margin-bottom: 1rem;">
        <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; background: var(--danger-subtle); border: 1px solid var(--danger-border);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--danger); text-transform: uppercase;">Alpa Tinggi (&ge; 3x)</div>
            <div style="font-size: 1.45rem; font-weight: 800; color: var(--danger); margin-top: 0.2rem; font-variant-numeric: tabular-nums;">
                {{ $earlyWarning['high_alpa_count'] ?? 0 }} Siswa
            </div>
        </div>
        <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; background: var(--gold-subtle); border: 1px solid var(--gold-border);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--royal-gold-hover); text-transform: uppercase;">Rawan Akademik (&ge; 3 Mapel &lt; 75)</div>
            <div style="font-size: 1.45rem; font-weight: 800; color: var(--royal-gold-hover); margin-top: 0.2rem; font-variant-numeric: tabular-nums;">
                {{ $earlyWarning['remedial_risk_count'] ?? 0 }} Siswa
            </div>
        </div>
        <div style="padding: 0.85rem 1rem; border-radius: 0.65rem; background: var(--navy-subtle); border: 1px solid rgba(10, 30, 57, 0.16);">
            <div style="font-size: 0.75rem; font-weight: 700; color: var(--primary-navy); text-transform: uppercase;">Izin/Sakit Menunggu Validasi</div>
            <div style="font-size: 1.45rem; font-weight: 800; color: var(--primary-navy); margin-top: 0.2rem; font-variant-numeric: tabular-nums;">
                {{ $earlyWarning['pending_attendance_approvals'] ?? 0 }} Pengajuan
            </div>
        </div>
    </div>

    @if(!empty($earlyWarning['top_high_alpa']))
        <div style="font-size: 0.825rem; color: var(--text-muted); border-top: 1px solid var(--border); padding-top: 0.75rem;">
            <strong style="color: var(--text-main);">Prioritas Pembinaan Alpa:</strong>
            @foreach(array_slice($earlyWarning['top_high_alpa'], 0, 3) as $st)
                <button type="button" onclick="openAiLetterModal({{ $st['id'] }})" style="margin-left: 0.35rem; background: var(--background); border: 1px solid var(--border); padding: 0.15rem 0.55rem; border-radius: 999px; font-size: 0.775rem; cursor: pointer; color: var(--text-main);" title="Klik untuk buat draf surat panggilan">
                    {{ $st['nama'] }} ({{ $st['kelas'] }} · <strong>{{ $st['total_alpa'] }}x</strong>)
                </button>
            @endforeach
        </div>
    @endif
</div>

<!-- Modal Generator Surat Sekolah (AI) -->
<div id="ai-letter-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(6, 15, 31, 0.55); z-index: 9995; display: none; align-items: center; justify-content: center; padding: 1rem;">
    <div class="card" style="width: 100%; max-width: 620px; max-height: 90vh; overflow-y: auto;">
        <div style="display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid var(--border); padding-bottom: 0.75rem; margin-bottom: 1rem;">
            <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700;">
                <i class='bx bx-file-blank' style="color: var(--royal-gold-hover);"></i> Generator Draf Surat Resmi (AI)
            </h4>
            <button type="button" onclick="closeAiLetterModal()" style="background: none; border: none; font-size: 1.4rem; cursor: pointer; color: var(--text-muted);">&times;</button>
        </div>

        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 0.85rem; margin-bottom: 0.85rem;">
            <div class="form-group" style="margin-bottom: 0;">
                <label class="form-label">Jenis Dokumen</label>
                <select id="aiLetterType" class="form-input" onchange="toggleAiLetterStudentField()">
                    <option value="panggilan_ortu">Surat Panggilan Orang Tua</option>
                    <option value="pengumuman">Pengumuman Resmi Sekolah</option>
                </select>
            </div>
            <div class="form-group" id="aiLetterStudentGroup" style="margin-bottom: 0;">
                <label class="form-label">Siswa Prioritas (Alpa Tinggi)</label>
                <select id="aiLetterStudentId" class="form-input">
                    @foreach(($earlyWarning['top_high_alpa'] ?? []) as $st)
                        <option value="{{ $st['id'] }}">{{ $st['nama'] }} ({{ $st['kelas'] }} - {{ $st['total_alpa'] }}x alpa)</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="form-group" style="margin-bottom: 0.85rem;">
            <label class="form-label">Perihal / Topik Tambahan</label>
            <input type="text" id="aiLetterTopik" class="form-input" placeholder="Contoh: Pembinaan kedisiplinan kehadiran semester ganjil / Jadwal UAS...">
        </div>

        <div style="display: flex; gap: 0.5rem; justify-content: flex-end; margin-bottom: 0.85rem;">
            <button type="button" id="btnGenLetterAi" onclick="submitAiLetter()" class="btn btn-gold">
                <i class='bx bx-sparkles'></i> Susun Draf Surat
            </button>
        </div>

        <textarea id="aiLetterOutput" rows="9" class="form-input" placeholder="Draf surat akan muncul di sini..." style="width: 100%; font-size: 0.85rem; line-height: 1.55;"></textarea>
        <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 0.65rem;">
            <small id="aiLetterMeta" style="color: var(--text-muted);"></small>
            <button type="button" onclick="copyAiLetter()" class="btn btn-secondary" style="font-size: 0.8rem;">
                <i class='bx bx-copy'></i> Salin Teks Surat
            </button>
        </div>
    </div>
</div>

<script>
    function openAiLetterModal(studentId = null) {
        const modal = document.getElementById('ai-letter-modal');
        modal.classList.remove('hidden');
        modal.style.display = 'flex';
        if (studentId) {
            document.getElementById('aiLetterType').value = 'panggilan_ortu';
            document.getElementById('aiLetterStudentId').value = String(studentId);
        }
        toggleAiLetterStudentField();
    }

    function closeAiLetterModal() {
        const modal = document.getElementById('ai-letter-modal');
        modal.classList.add('hidden');
        modal.style.display = 'none';
    }

    function toggleAiLetterStudentField() {
        const type = document.getElementById('aiLetterType').value;
        document.getElementById('aiLetterStudentGroup').style.display = (type === 'panggilan_ortu') ? 'block' : 'none';
    }

    async function submitAiLetter() {
        const btn = document.getElementById('btnGenLetterAi');
        const out = document.getElementById('aiLetterOutput');
        const meta = document.getElementById('aiLetterMeta');
        const type = document.getElementById('aiLetterType').value;
        const studentId = document.getElementById('aiLetterStudentId')?.value || null;
        const topik = document.getElementById('aiLetterTopik').value;

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menyusun...";
        meta.textContent = 'Menyusun draf surat resmi...';

        try {
            const res = await fetch("{{ route('ai.letter.generate') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ type, student_id: type === 'panggilan_ortu' ? studentId : null, topik })
            });
            const payload = await res.json();
            if (res.ok && payload.success) {
                out.value = payload.letter || '';
                meta.textContent = `Dihasilkan oleh: ${payload.provider}`;
            } else {
                meta.textContent = payload.message || 'Gagal menyusun surat.';
            }
        } catch (err) {
            meta.textContent = 'Terjadi gangguan jaringan saat menyusun surat.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-sparkles'></i> Susun Draf Surat";
        }
    }

    function copyAiLetter() {
        const out = document.getElementById('aiLetterOutput');
        if (!out.value.trim()) return;
        navigator.clipboard?.writeText(out.value);
        document.getElementById('aiLetterMeta').textContent = 'Draf surat berhasil disalin.';
    }
</script>
@endif
