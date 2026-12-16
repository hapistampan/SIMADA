@extends('layouts.app')
@section('title', 'Input Nilai Mata Pelajaran')

@section('content')
<div class="mb-6 flex justify-between items-center flex-wrap gap-4">
    <div>
        <h2 class="text-2xl font-bold" style="color: var(--text-primary);">Input Nilai Mata Pelajaran</h2>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Mata Pelajaran yang Anda ampu: <strong>{{ $subject ? $subject->nama_mapel : 'Belum Diatur' }}</strong></p>
    </div>
    @if(isset($isLocked) && $isLocked)
        <span style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 0.5rem 1rem; border-radius: 2rem; font-weight: bold; font-size: 0.875rem; display: flex; align-items: center; gap: 0.5rem;">
            <i class='bx bx-lock-alt'></i> Nilai Dikunci
        </span>
    @endif
</div>

@if(!$subject)
    <div style="color: var(--danger); background: rgba(239, 68, 68, 0.1); padding: 2rem; border-radius: 0.5rem; text-align: center;">
        <i class='bx bx-error-circle' style="font-size: 3rem; margin-bottom: 1rem;"></i>
        <h4>Mata Pelajaran Belum Diatur</h4>
        <p>Anda belum memiliki mata pelajaran yang diampu. Silakan hubungi Admin.</p>
    </div>
@else
    @forelse($groupedStudents as $kelasName => $murids)
        <div class="card mb-6" style="border-radius: 1rem; overflow: hidden; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);">
            <div style="background-color: var(--warm-ivory); border-bottom: 1px solid var(--border); padding: 1rem 1.5rem; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="font-size: 1.125rem; font-weight: 700; color: var(--primary); display: flex; align-items: center; gap: 0.5rem;">
                    <i class='bx bx-buildings'></i> Kelas: {{ $kelasName }}
                </h3>
                <span style="background: var(--surface); color: var(--text-muted); padding: 0.25rem 0.75rem; border-radius: 1rem; font-size: 0.8rem; font-weight: 600; border: 1px solid var(--border);">
                    {{ count($murids) }} Siswa
                </span>
            </div>
            
            <form action="{{ route('guru.subject_scores.store') }}" method="POST">
                @csrf
                <div style="overflow-x: auto;">
                    <style>
                        .table-scores { width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem; }
                        .table-scores th { padding: 1rem 1.5rem; font-weight: 600; color: var(--text-muted); background-color: var(--surface); border-bottom: 2px solid var(--border); }
                        .table-scores td { padding: 0.75rem 1.5rem; border-bottom: 1px solid var(--border); transition: all 0.2s ease; }
                        .table-scores tr { background-color: var(--surface); }
                        .table-scores tr:hover { background-color: var(--surface-hover); }
                        
                        .score-input {
                            width: 100%; padding: 0.6rem; border-radius: 0.5rem; border: 1px solid var(--border);
                            transition: all 0.2s; font-weight: 600; color: var(--text-main); background: var(--surface);
                        }
                        .score-input:focus {
                            border-color: var(--royal-gold); outline: none; box-shadow: 0 0 0 3px rgba(213, 164, 58, 0.18);
                        }
                        .score-input:invalid {
                            border-color: var(--danger); background: rgba(239, 68, 68, 0.05);
                        }
                        .score-input:not(:placeholder-shown):valid {
                            border-color: rgba(16, 185, 129, 0.5); background: rgba(16, 185, 129, 0.05);
                        }
                    </style>
                    <table class="table-scores">
                        <thead>
                            <tr>
                                <th>NIS</th>
                                <th>Nama Siswa</th>
                                <th style="width: 250px;">Nilai {{ $subject->nama_mapel }}</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($murids as $s)
                            <tr>
                                <td style="font-family: monospace; color: var(--text-muted);">{{ $s->id_siswa ?? '-' }}</td>
                                <td style="font-weight: 600; color: var(--text-primary);">{{ $s->name }}</td>
                                <td>
                                    <input type="number" name="student_scores[{{ $s->id }}]" class="score-input" min="0" max="100" step="0.01" value="{{ $subjectScores[$s->id] ?? '' }}" placeholder="0 - 100" {{ (isset($isLocked) && $isLocked) ? 'disabled' : '' }}>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if(!isset($isLocked) || !$isLocked)
                <div style="padding: 1rem 1.5rem; background-color: rgba(0,0,0,0.01); border-top: 1px solid var(--border); text-align: right;">
                    <button type="submit" class="btn btn-gold">
                        <i class='bx bx-save'></i> Simpan Nilai Kelas Ini
                    </button>
                </div>
                @endif
            </form>
        </div>
    @empty
        <div style="color: var(--text-muted); text-align: center; padding: 4rem;">
            <i class='bx bx-group' style="font-size: 4rem; opacity: 0.2; margin-bottom: 1rem;"></i>
            <p>Belum ada data siswa.</p>
        </div>
    @endforelse
@endif
@endsection
