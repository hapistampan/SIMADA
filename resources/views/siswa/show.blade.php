@extends('layouts.app')
@section('title', 'Detail Nilai Siswa')

@section('content')
<div class="card mb-4">
    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Detail Nilai: {{ $user->name }}</h3>
    
    @if($criteria->isEmpty())
        <div style="color: var(--danger); background: rgba(239, 68, 68, 0.1); padding: 1rem; border-radius: 0.5rem;">
            Kriteria belum diatur oleh admin.
        </div>
    @else
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem;">
            @foreach($criteria as $c)
            <div class="form-group" style="background: rgba(0,0,0,0.02); padding: 1rem; border-radius: 0.5rem; border: 1px solid var(--border);">
                <label class="form-label" style="margin-bottom: 0.5rem;">{{ $c->name }} ({{ ucfirst($c->type) }})</label>
                
                @can('updateScores', App\Models\User::class)
                    <!-- Guru/Admin bisa melihat input form -->
                    <input type="number" name="scores[{{ $c->id }}]" class="form-input" required min="0" step="0.01" value="{{ $scores[$c->id] ?? '' }}">
                @else
                    <!-- Siswa hanya bisa melihat angka -->
                    <div style="font-size: 1.5rem; font-weight: bold; color: var(--primary);">
                        {{ $scores[$c->id] ?? 'Belum Dinilai' }}
                    </div>
                @endcan
            </div>
            @endforeach
        </div>

        @can('updateScores', App\Models\User::class)
            <div style="margin-top: 2rem;">
                <button class="btn btn-primary">
                    <i class='bx bx-edit'></i> Edit Nilai
                </button>
            </div>
        @endcan
    @endif
</div>

<div class="card mb-4">
    <h3 style="font-size: 1.25rem; font-weight: 600; margin-bottom: 1rem;">Nilai Mata Pelajaran</h3>
    @if($subjectScores->isEmpty())
        <p style="color: var(--text-muted); font-style: italic;">Belum ada nilai mata pelajaran yang diinput.</p>
    @else
        <div style="overflow-x: auto;">
            <table style="width: 100%; border-collapse: collapse; text-align: left;">
                <thead>
                    <tr style="border-bottom: 1px solid var(--border);">
                        <th style="padding: 1rem; color: var(--text-muted); font-weight: 600;">Mata Pelajaran</th>
                        <th style="padding: 1rem; color: var(--text-muted); font-weight: 600; text-align: right;">Nilai</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($subjectScores as $ss)
                    <tr style="border-bottom: 1px solid var(--border);">
                        <td style="padding: 1rem; font-weight: 500;">{{ $ss->subject->nama_mapel }}</td>
                        <td style="padding: 1rem; text-align: right;">
                            <span style="font-size: 1.125rem; font-weight: bold; color: var(--primary);">
                                {{ $ss->score }}
                            </span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
