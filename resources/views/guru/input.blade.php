@extends('layouts.app')
@section('title', 'Input Nilai Siswa')

@section('content')
<div class="card mb-4">
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem;">
        <h3 style="font-size: 1.25rem; font-weight: 600;">Input Nilai & Absensi Siswa</h3>
        @if(isset($isLocked) && $isLocked)
            <span style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 0.5rem 1rem; border-radius: 2rem; font-weight: bold;">
                <i class='bx bx-lock-alt'></i> Nilai Dikunci
            </span>
        @else
            <form action="{{ route('guru.scores.lock') }}" method="POST" onsubmit="return confirm('Yakin ingin mengunci nilai? Setelah dikunci, nilai tidak bisa diubah oleh siapapun!');">
                @csrf
                <button type="submit" class="btn" style="background: var(--danger); color: white;">
                    <i class='bx bx-lock-alt'></i> Kunci Nilai
                </button>
            </form>
        @endif
    </div>
    
    <form action="{{ route('guru.input') }}" method="GET" style="margin-bottom: 2rem; border-bottom: 1px solid var(--border); padding-bottom: 2rem;">
        <div style="display: flex; gap: 1.5rem; flex-wrap: wrap;">
            <div class="form-group" style="flex: 1; min-width: 200px;">
                <label class="form-label" style="font-weight: 600;"><i class='bx bx-buildings'></i> Filter Kelas</label>
                <select id="kelasSelector" class="form-input" onchange="filterSiswa()">
                    <option value="all">Semua Kelas</option>
                    @foreach($groupedStudents as $kelasName => $murids)
                        <option value="{{ Str::slug($kelasName) }}">{{ $kelasName }}</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group" style="flex: 2; min-width: 250px;">
                <label class="form-label" style="font-weight: 600;"><i class='bx bx-user'></i> Pilih Siswa</label>
                <div style="display: flex; gap: 0.5rem;">
                    <select name="student_id" id="siswaSelector" class="form-input" required onchange="this.form.submit()">
                        <option value="">-- Pilih Siswa --</option>
                        @foreach($groupedStudents as $kelasName => $murids)
                            @foreach($murids as $s)
                                <option value="{{ $s->id }}" data-kelas="{{ Str::slug($kelasName) }}" {{ ($selectedStudent && $selectedStudent->id == $s->id) ? 'selected' : '' }}>
                                    {{ $s->name }} ({{ $kelasName }})
                                </option>
                            @endforeach
                        @endforeach
                    </select>
                    <noscript><button type="submit" class="btn btn-primary">Pilih</button></noscript>
                </div>
            </div>
        </div>
    </form>

    <script>
        function filterSiswa() {
            const kelas = document.getElementById('kelasSelector').value;
            const siswaSelector = document.getElementById('siswaSelector');
            const options = siswaSelector.querySelectorAll('option[data-kelas]');
            
            let firstVisible = null;
            options.forEach(opt => {
                if (kelas === 'all' || opt.getAttribute('data-kelas') === kelas) {
                    opt.style.display = '';
                    if (!firstVisible) firstVisible = opt;
                } else {
                    opt.style.display = 'none';
                }
            });

            // Reset selection to placeholder when filter changes
            siswaSelector.value = "";
        }

        // Auto-select the correct class filter on page load if a student is already selected
        document.addEventListener('DOMContentLoaded', () => {
            const siswaSelector = document.getElementById('siswaSelector');
            const selectedOption = siswaSelector.options[siswaSelector.selectedIndex];
            if (selectedOption && selectedOption.value) {
                const kelas = selectedOption.getAttribute('data-kelas');
                if (kelas) {
                    document.getElementById('kelasSelector').value = kelas;
                    filterSiswa();
                    siswaSelector.value = selectedOption.value; // restore selection
                }
            }
        });
    </script>

    @if($selectedStudent)
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 1rem; flex-wrap: wrap; gap: 0.5rem;">
        <h4 style="margin: 0; color: var(--primary);">Data Penilaian: {{ $selectedStudent->name }}</h4>
        <a href="{{ route('rapor.siswa', $selectedStudent->id) }}" target="_blank" class="btn btn-secondary" style="font-size: 0.85rem;">
            <i class='bx bx-file-blank'></i> Lihat Rapor & Rekap Lengkap Siswa Ini <i class='bx bx-link-external'></i>
        </a>
    </div>
    
    @if($criteria->isEmpty())
        <div style="color: var(--danger); background: rgba(239, 68, 68, 0.1); padding: 1rem; border-radius: 0.5rem;">
            Kriteria belum diatur oleh admin. Silakan hubungi administrator.
        </div>
    @else
        <form action="{{ route('guru.scores.store') }}" method="POST">
            @csrf
            <input type="hidden" name="student_id" value="{{ $selectedStudent->id }}">
            
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 1.5rem; background: var(--surface); padding: 1.5rem; border-radius: 1rem; border: 1px solid var(--border);">
                @foreach($criteria as $c)
                @php
                    $isAuto = false;
                    $autoVal = '';
                    $autoHint = 'Nilai ini dihitung otomatis dari sistem.';
                    $nameLower = strtolower($c->name);
                    
                    if (str_contains($nameLower, 'akademik') && !str_contains($nameLower, 'non')) {
                        $isAuto = true;
                        $autoVal = $autoScores['akademik'] ?? 0;
                        $autoHint = 'Dihitung otomatis dari rata-rata nilai mata pelajaran.';
                    } elseif (str_contains($nameLower, 'hadir') || str_contains($nameLower, 'absensi')) {
                        $isAuto = true;
                        $autoVal = $autoScores['kehadiran'] ?? 0;
                        $autoHint = 'Dihitung otomatis dari persentase kehadiran ((hadir + terlambat) / total absensi × 100%).';
                    } elseif (str_contains($nameLower, 'prestasi')) {
                        $isAuto = true;
                        $autoVal = (int) round($autoScores['prestasi'] ?? ($scores[$c->id] ?? 0));
                        $autoHint = 'Dihitung otomatis dari data sertifikat/prestasi siswa. Nilai 0 jika belum memiliki prestasi.';
                    }

                    
                    $finalVal = $isAuto ? $autoVal : ($scores[$c->id] ?? '');
                    if (str_contains($nameLower, 'prestasi') && $finalVal !== '') {
                        $finalVal = (int) round($finalVal);
                    }
                @endphp
                <div class="form-group" style="margin-bottom: 0;">
                    <label class="form-label" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.5rem; color: var(--text-main); font-weight: 600;">
                        <span>
                            <i class='bx {{ $c->type == "benefit" ? "bx-trending-up" : "bx-trending-down" }}' style="color: {{ $c->type == "benefit" ? "var(--primary)" : "var(--danger)" }};"></i> 
                            {{ $c->name }} 
                            <span style="font-size: 0.75rem; color: var(--text-muted); font-weight: normal;">({{ ucfirst($c->type) }})</span>
                        </span>
                        @if($isAuto)
                            <span style="font-size: 0.7rem; background: rgba(16, 185, 129, 0.1); color: var(--secondary); padding: 0.2rem 0.5rem; border-radius: 1rem; font-weight: 600;"><i class='bx bx-bot'></i> Otomatis</span>
                        @endif
                    </label>
                    <input type="number" name="scores[{{ $c->id }}]" class="form-input" required min="0" max="100" step="{{ str_contains($nameLower, 'prestasi') ? '1' : '0.01' }}" value="{{ $finalVal }}" {{ (isset($isLocked) && $isLocked) || $isAuto ? 'readonly' : '' }} style="{{ $isAuto ? 'background-color: var(--background); border-color: rgba(16, 185, 129, 0.3); color: var(--secondary); cursor: not-allowed; font-weight: 600;' : '' }}">
                    @if($isAuto)
                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.35rem;">
                            {{ $autoHint }}
                        </div>
                    @endif
                </div>
                @endforeach
            </div>

            @if(!isset($isLocked) || !$isLocked)
            <div style="margin-top: 2rem;">
                <button type="submit" class="btn btn-primary">
                    <i class='bx bx-save'></i> Simpan Nilai
                </button>
            </div>
            @endif
        </form>
    @endif
    @else
        <div style="color: var(--text-muted); text-align: center; padding: 2rem;">
            Silakan pilih siswa terlebih dahulu untuk melihat/menginput form nilai.
        </div>
    @endif
</div>
@endsection
