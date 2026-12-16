@extends('layouts.app')
@section('title', 'Dashboard Siswa')

@section('content')
<!-- Welcome Banner (Institutional Navy & Royal Gold) -->
<div class="welcome-banner siswa-banner mb-6">
    <div class="banner-content">
        <h2>Halo, <span>{{ auth()->user()->name }}</span> 🎓</h2>
        <p style="max-width: 560px;">Terus semangat belajarnya! Berikut adalah ringkasan hasil belajar, peringkat SPK SMART, dan jadwal akademik Anda hari ini.</p>
    </div>
    <div class="banner-icon">
        <i class='bx bxs-award'></i>
    </div>
</div>

<!-- SMART Score & Ranking (Hero Section) -->
@if($result)
    <div class="hero-stats mb-6">
        <!-- Rank Kelas Card -->
        <div class="hero-card rank-card">
            <div class="hero-icon"><i class='bx bxs-award'></i></div>
            <div class="hero-data">
                <p class="hero-label">Peringkat Kelas</p>
                <div class="hero-value">
                    <span class="hash">#</span>{{ $result->rank_kelas ?? $result->rank }}
                </div>
                <p class="hero-subtext">Kelas {{ $result->kelas ?? (auth()->user()->kelas->nama_kelas ?? '-') }}</p>
            </div>
        </div>

        @if($result->tingkat === '12' && $result->rank_juara_umum)
            <!-- Juara Umum Kelas 12 (Calon Lulusan) -->
            <div class="hero-card gold-card">
                <div class="hero-icon"><i class='bx bxs-crown'></i></div>
                <div class="hero-data">
                    <p class="hero-label">Juara Umum Lulusan</p>
                    <div class="hero-value">
                        <span class="hash">#</span>{{ $result->rank_juara_umum }}
                    </div>
                    <p class="hero-subtext">dari seluruh Calon Lulusan Kelas XII</p>
                </div>
            </div>
        @else
            <!-- Rank Jurusan / Angkatan (Kelas 10 & 11) -->
            <div class="hero-card gold-card">
                <div class="hero-icon"><i class='bx bxs-trophy'></i></div>
                <div class="hero-data">
                    <p class="hero-label">Peringkat Jurusan</p>
                    <div class="hero-value">
                        <span class="hash">#</span>{{ $result->rank_jurusan_tingkat ?? $result->rank }}
                    </div>
                    <p class="hero-subtext">Tingkat {{ $result->tingkat ?? '10' }} {{ $result->jurusan ?? '' }}</p>
                </div>
            </div>
        @endif
        
        <!-- Score Card -->
        <div class="hero-card score-card">
            <div class="hero-icon"><i class='bx bxs-star'></i></div>
            <div class="hero-data">
                <p class="hero-label">Skor Akhir SMART</p>
                <div class="hero-value">
                    {{ number_format($result->final_score, 1) }}
                </div>
                <p class="hero-subtext">Skala Penilaian 0–100</p>
            </div>
        </div>
    </div>

    @if($result->tingkat === '12' && $result->rekomendasi_karir)
        <!-- Bimbingan Karir & BKK Card (Khusus Kelas 12) -->
        <div class="card mb-6" style="border-left: 5px solid var(--royal-gold);">
            <div class="flex items-center justify-between gap-4 flex-wrap">
                <div class="flex items-center gap-4 flex-wrap" style="flex: 1;">
                    <div style="width: 48px; height: 48px; border-radius: 0.75rem; background: var(--gold-subtle); color: var(--royal-gold-hover); border: 1px solid var(--gold-border); display: flex; align-items: center; justify-content: center; font-size: 1.75rem; flex-shrink: 0;">
                        <i class='bx bxs-briefcase-alt-2'></i>
                    </div>
                    <div style="flex: 1;">
                        <span style="font-size: 0.72rem; font-weight: 800; color: var(--royal-gold-hover); text-transform: uppercase; letter-spacing: 0.06em;">
                            Rekomendasi Bimbingan Karir &amp; Bursa Kerja Khusus (BKK)
                        </span>
                        <h4 style="margin: 0.25rem 0 0 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main);">
                            {{ $result->rekomendasi_karir }}
                        </h4>
                        <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                            Berdasarkan evaluasi SPK SMART, Anda diprioritaskan oleh sekolah dalam bimbingan karir, penempatan kerja industri, atau studi lanjut.
                        </p>
                    </div>
                </div>
                <button type="button" id="btnSiswaBkkAi" onclick="loadPersonalBkkAdvice()" class="btn btn-gold" style="white-space: nowrap;">
                    <i class='bx bx-sparkles'></i> Analisis Karir Personal (AI)
                </button>
            </div>
            <div id="siswa-bkk-advice-box" style="display: none; margin-top: 1rem; padding: 1rem 1.25rem; border-radius: 0.65rem; background: var(--background); border: 1px solid var(--border); font-size: 0.875rem; line-height: 1.65;"></div>
        </div>
    @endif
@else
    <div class="empty-state-card mb-6">
        <div class="icon-ring"><i class='bx bx-hourglass'></i></div>
        <h3>Belum Ada Data Peringkat</h3>
        <p>Sistem belum melakukan perhitungan nilai akhir untuk Anda. Tetap semangat mengumpulkan nilai terbaik!</p>
    </div>
@endif

<!-- AI Assistant Quick Launch Card -->
<div class="card ai-launch-card mb-6">
    <div class="flex justify-between items-center flex-wrap gap-4">
        <div class="flex items-center gap-4">
            <div class="ai-launch-icon">
                <i class='bx bx-bot'></i>
            </div>
            <div>
                <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                    Asisten AI Belajar <span class="ai-badge-chip">GEMINI 3.5 FLASH</span>
                </h4>
                <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                    Konsultasikan analisis ranking SMART Anda, rekap absensi, atau tips belajar interaktif.
                </p>
            </div>
        </div>
        <div class="flex gap-2 flex-wrap">
            <button type="button" onclick="toggleAiChat('Bagaimana analisis ranking SMART saya dan apa yang harus saya tingkatkan?')" class="btn btn-secondary">
                <i class='bx bx-analyse'></i> Analisis Ranking
            </button>
            <button type="button" onclick="toggleAiChat('Simulasi What-If: jika nilai naik 5 dan kehadiran 98%')" class="btn btn-secondary">
                <i class='bx bx-trending-up'></i> Simulasi What-If
            </button>
            <button type="button" onclick="toggleAiChat('Cek rekap absensi saya dan apakah ada catatan alpa?')" class="btn btn-secondary">
                <i class='bx bx-calendar-check'></i> Cek Absensi
            </button>
            <button type="button" onclick="toggleAiChat()" class="btn btn-gold">
                <i class='bx bx-message-square-dots'></i> Buka Chat AI
            </button>
        </div>
    </div>
</div>

<!-- Tutor Belajar & Persiapan UKK Adaptif -->
@php
    $weakestSubject = $academicProfile['weak_subjects'][0] ?? null;
@endphp
<div class="card mb-6" style="border-left: 4px solid var(--primary-navy);">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h4 style="margin: 0; font-size: 1.05rem; font-weight: 700; color: var(--text-main); display: flex; align-items: center; gap: 0.5rem;">
                <i class='bx bx-brain' style="color: var(--primary-navy);"></i> Tutor Belajar &amp; Persiapan UKK Adaptif ({{ $academicProfile['jurusan_kode'] ?? 'SMK' }})
            </h4>
            <p style="margin: 0.25rem 0 0 0; font-size: 0.85rem; color: var(--text-muted);">
                @if($weakestSubject)
                    Fokus penguatan disarankan: <strong>{{ $weakestSubject['nama_mapel'] }}</strong> (rata-rata <strong>{{ $weakestSubject['rata_nilai'] }}</strong>).
                @else
                    Latih materi kompetensi kejuruan dengan rangkuman &amp; kuis 3 soal instan berbasis AI.
                @endif
            </p>
        </div>
        <div style="display: flex; gap: 0.5rem; align-items: center; flex-wrap: wrap;">
            <input type="text" id="ukkSubjectInput" class="form-input" value="{{ $weakestSubject['nama_mapel'] ?? '' }}" placeholder="Nama mapel (kosong = otomatis terlemah)" style="min-width: 240px; padding: 0.45rem 0.75rem;">
            <button type="button" id="btnStartUkkQuiz" onclick="startUkkQuizAi()" class="btn btn-primary" style="white-space: nowrap;">
                <i class='bx bx-book-content'></i> Mulai Latihan Soal UKK
            </button>
        </div>
    </div>
    <div id="ukk-quiz-container" style="display: none; margin-top: 1.25rem; border-top: 1px solid var(--border); padding-top: 1.15rem;"></div>
</div>

<div class="dashboard-grid">
    <!-- Left Column: Grades Grid -->
    <div class="left-col">
        <div class="card p-0 overflow-hidden">
            <div class="card-header">
                <h3 class="section-title mb-0"><i class='bx bx-book-open'></i> Nilai Mata Pelajaran</h3>
            </div>
            
            @if(isset($subjectScores) && $subjectScores->count() > 0)
                <div class="grades-grid">
                    @foreach($subjectScores as $ss)
                        <div class="grade-item">
                            <div class="grade-icon"><i class='bx bx-book-bookmark'></i></div>
                            <div class="grade-info">
                                <h4>{{ $ss->subject->nama_mapel ?? 'Terhapus' }}</h4>
                                <div class="score-badge">{{ $ss->score }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-list">
                    <i class='bx bx-book'></i>
                    <p>Belum ada nilai mata pelajaran yang diinput oleh guru.</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Right Column: Today's Schedule -->
    <div class="right-col">
        <div class="card p-0 overflow-hidden">
            <div class="card-header" style="background: var(--gold-subtle); border-bottom-color: var(--gold-border);">
                <h3 class="section-title mb-0"><i class='bx bx-calendar-event'></i> Jadwal Hari Ini ({{ $today }})</h3>
            </div>
            
            @if(isset($schedules) && $schedules->count() > 0)
                <div class="schedule-list">
                    @foreach($schedules as $sch)
                        <div class="schedule-item">
                            <div class="time-block">
                                <span class="start">{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }}</span>
                                <span class="end">{{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}</span>
                            </div>
                            <div class="subject-block">
                                <strong>{{ $sch->subject->nama_mapel ?? 'Mapel Terhapus' }}</strong>
                                <span><i class='bx bx-user-pin'></i> {{ $sch->teacher->name ?? 'N/A' }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-list">
                    <i class='bx bx-coffee'></i>
                    <p>Hore! Tidak ada jadwal pelajaran hari ini.</p>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
    /* Layout */
    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.5rem;
        align-items: start;
    }
    @media (max-width: 992px) {
        .dashboard-grid {
            grid-template-columns: 1fr;
        }
    }

    /* Hero Stats (Ranking & Score) */
    .hero-stats {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
        gap: 1.5rem;
    }
    .hero-card {
        border-radius: 0.875rem;
        padding: 1.65rem 1.5rem;
        color: white;
        display: flex;
        align-items: center;
        gap: 1.25rem;
        box-shadow: var(--shadow-md);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .hero-card:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-lg);
    }
    .rank-card {
        background: linear-gradient(135deg, #14532D 0%, #15803D 100%);
        border: 1px solid rgba(187, 247, 208, 0.25);
    }
    .gold-card {
        background: linear-gradient(135deg, #9A6E14 0%, #D5A43A 100%);
        border: 1px solid rgba(255, 255, 255, 0.25);
        color: #FFFFFF;
    }
    .score-card {
        background: linear-gradient(135deg, var(--deep-navy) 0%, var(--primary-navy) 100%);
        border: 1px solid rgba(213, 164, 58, 0.35);
    }
    .hero-icon {
        background: rgba(255, 255, 255, 0.16);
        width: 56px; height: 56px;
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.85rem;
        flex-shrink: 0;
    }
    .score-card .hero-icon {
        color: var(--royal-gold);
    }
    .hero-data {
        flex: 1;
    }
    .hero-label {
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        opacity: 0.9;
        margin-bottom: 0.2rem;
    }
    .hero-value {
        font-size: 2.5rem;
        font-weight: 800;
        line-height: 1;
        margin-bottom: 0.35rem;
        font-variant-numeric: tabular-nums;
    }
    .hero-value .hash {
        font-size: 1.65rem;
        opacity: 0.75;
        margin-right: 0.15rem;
    }
    .hero-subtext {
        font-size: 0.8rem;
        opacity: 0.88;
    }

    /* Empty States */
    .empty-state-card {
        background: var(--surface);
        border: 1px dashed var(--border);
        border-radius: 1rem;
        padding: 3rem 1.5rem;
        text-align: center;
        color: var(--text-muted);
    }
    .icon-ring {
        width: 72px; height: 72px;
        background: var(--gold-subtle);
        color: var(--royal-gold);
        border: 1px solid var(--gold-border);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        margin: 0 auto 1.25rem auto;
    }
    .empty-list {
        padding: 3rem 1rem;
        text-align: center;
        color: var(--text-muted);
    }
    .empty-list i {
        font-size: 3rem;
        opacity: 0.25;
        margin-bottom: 1rem;
        display: block;
    }

    /* Section Elements */
    .card-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
    }

    /* Grades Grid */
    .grades-grid {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 1.15rem;
        padding: 1.5rem;
        background: var(--background);
    }
    .grade-item {
        background: var(--surface);
        border: 1px solid var(--border);
        border-radius: 0.75rem;
        padding: 1rem 1.15rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        transition: transform 0.2s, box-shadow 0.2s, border-color 0.2s;
    }
    .grade-item:hover {
        transform: translateY(-2px);
        box-shadow: var(--shadow-sm);
        border-color: var(--royal-gold);
    }
    .grade-icon {
        width: 42px; height: 42px;
        background: var(--gold-subtle);
        color: var(--royal-gold-hover);
        border: 1px solid var(--gold-border);
        border-radius: 0.5rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        flex-shrink: 0;
    }
    [data-theme="dark"] .grade-icon {
        color: var(--royal-gold);
    }
    .grade-info {
        flex: 1;
        overflow: hidden;
    }
    .grade-info h4 {
        margin: 0 0 0.35rem 0;
        font-size: 0.85rem;
        color: var(--text-muted);
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }
    .score-badge {
        display: inline-block;
        font-size: 1.45rem;
        font-weight: 800;
        color: var(--text-main);
    }

    /* Schedule List */
    .schedule-list {
        display: flex;
        flex-direction: column;
    }
    .schedule-item {
        display: flex;
        padding: 1.15rem 1.5rem;
        border-bottom: 1px solid var(--border);
        background: var(--surface);
        transition: background 0.2s;
    }
    .schedule-item:hover {
        background: var(--surface-hover);
    }
    .schedule-item:last-child {
        border-bottom: none;
    }
    .time-block {
        display: flex;
        flex-direction: column;
        justify-content: center;
        min-width: 70px;
        border-right: 2px solid var(--gold-border);
        padding-right: 1rem;
        margin-right: 1rem;
    }
    .time-block .start {
        font-weight: 700;
        color: var(--royal-gold-hover);
        font-size: 1.05rem;
    }
    [data-theme="dark"] .time-block .start {
        color: var(--royal-gold);
    }
    .time-block .end {
        font-size: 0.8rem;
        color: var(--text-muted);
    }
    .subject-block {
        display: flex;
        flex-direction: column;
        justify-content: center;
    }
    .subject-block strong {
        font-size: 1rem;
        color: var(--text-main);
        margin-bottom: 0.25rem;
    }
    .subject-block span {
        font-size: 0.825rem;
        color: var(--text-muted);
        display: flex;
        align-items: center;
        gap: 0.3rem;
    }
</style>

<script>
    async function loadPersonalBkkAdvice() {
        const btn = document.getElementById('btnSiswaBkkAi');
        const box = document.getElementById('siswa-bkk-advice-box');
        if (!btn || !box) return;

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menganalisis...";
        box.style.display = 'block';
        box.textContent = 'Menyusun rekomendasi BKK personal berdasarkan nilai kejuruan, sertifikat, dan ekskul Anda...';

        try {
            const res = await fetch("{{ route('ai.bkk.recommend') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                }
            });
            const payload = await res.json();
            if (res.ok && payload.success) {
                box.innerHTML = typeof formatAiMarkdown === 'function'
                    ? formatAiMarkdown(payload.advice || '')
                    : (payload.advice || '');
                if (typeof updateQuotaUi === 'function' && payload.quota) {
                    updateQuotaUi(payload.quota, payload.tier);
                }
            } else {
                box.textContent = payload.message || 'Gagal memuat analisis karir BKK.';
            }
        } catch (err) {
            box.textContent = 'Terjadi gangguan jaringan saat menghubungi layanan BKK AI.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-sparkles'></i> Analisis Karir Personal (AI)";
        }
    }

    async function startUkkQuizAi() {
        const btn = document.getElementById('btnStartUkkQuiz');
        const container = document.getElementById('ukk-quiz-container');
        const subject = document.getElementById('ukkSubjectInput')?.value || '';

        btn.disabled = true;
        btn.innerHTML = "<i class='bx bx-loader-alt bx-spin'></i> Menyiapkan...";
        container.style.display = 'block';
        container.textContent = 'Menyusun ringkasan materi & 3 soal latihan adaptif...';

        try {
            const res = await fetch("{{ route('ai.tutor.quiz') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({ subject })
            });
            const payload = await res.json();
            if (!res.ok || !payload.success || !payload.quiz) {
                container.textContent = payload.message || 'Gagal menyiapkan latihan soal.';
                return;
            }
            if (typeof updateQuotaUi === 'function' && payload.quota) {
                updateQuotaUi(payload.quota, payload.tier);
            }
            renderUkkQuiz(container, payload.quiz, payload.provider);
        } catch (err) {
            container.textContent = 'Terjadi gangguan jaringan saat menyiapkan latihan soal.';
        } finally {
            btn.disabled = false;
            btn.innerHTML = "<i class='bx bx-book-content'></i> Mulai Latihan Soal UKK";
        }
    }

    function renderUkkQuiz(container, quiz, provider) {
        container.innerHTML = '';

        const header = document.createElement('div');
        header.style.cssText = 'margin-bottom: 1rem;';
        const title = document.createElement('h5');
        title.style.cssText = 'margin: 0 0 0.4rem 0; font-size: 1rem; font-weight: 700; color: var(--primary-navy);';
        title.textContent = `Materi Kunci: ${quiz.subject_name} (${provider})`;
        header.appendChild(title);

        const ul = document.createElement('ul');
        ul.style.cssText = 'margin: 0; padding-left: 1.25rem; font-size: 0.85rem; color: var(--text-muted);';
        (quiz.ringkasan_materi || []).forEach(point => {
            const li = document.createElement('li');
            li.textContent = point;
            ul.appendChild(li);
        });
        header.appendChild(ul);
        container.appendChild(header);

        const qList = document.createElement('div');
        qList.style.cssText = 'display: grid; gap: 0.85rem;';
        (quiz.questions || []).forEach((q, idx) => {
            const card = document.createElement('div');
            card.style.cssText = 'padding: 1rem; border-radius: 0.65rem; background: var(--background); border: 1px solid var(--border);';

            const qTitle = document.createElement('div');
            qTitle.style.cssText = 'font-weight: 700; font-size: 0.9rem; margin-bottom: 0.6rem; color: var(--text-main);';
            qTitle.textContent = `${idx + 1}. ${q.question}`;
            card.appendChild(qTitle);

            const feedback = document.createElement('div');
            feedback.style.cssText = 'display: none; margin-top: 0.6rem; padding: 0.55rem 0.75rem; border-radius: 0.45rem; font-size: 0.825rem;';

            const optsWrap = document.createElement('div');
            optsWrap.style.cssText = 'display: grid; gap: 0.4rem;';
            Object.entries(q.options || {}).forEach(([key, text]) => {
                const optBtn = document.createElement('button');
                optBtn.type = 'button';
                optBtn.className = 'btn btn-secondary';
                optBtn.style.cssText = 'text-align: left; justify-content: flex-start; font-size: 0.84rem; padding: 0.45rem 0.75rem;';
                optBtn.textContent = `${key}. ${text}`;
                optBtn.onclick = () => {
                    const isCorrect = key.toUpperCase() === String(q.answer || '').toUpperCase();
                    feedback.style.display = 'block';
                    feedback.style.background = isCorrect ? 'var(--success-subtle)' : 'var(--danger-subtle)';
                    feedback.style.color = isCorrect ? 'var(--success)' : 'var(--danger)';
                    feedback.style.border = isCorrect ? '1px solid var(--success-border)' : '1px solid var(--danger-border)';
                    feedback.textContent = (isCorrect ? 'Benar! ' : `Kurang tepat (Jawaban: ${q.answer}). `) + (q.explanation || '');
                };
                optsWrap.appendChild(optBtn);
            });

            card.appendChild(optsWrap);
            card.appendChild(feedback);
            qList.appendChild(card);
        });
        container.appendChild(qList);
    }
</script>
@endsection
