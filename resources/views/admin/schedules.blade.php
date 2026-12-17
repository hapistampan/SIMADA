@extends('layouts.app')
@section('title', 'Manajemen Jadwal')

@section('content')
<div class="card mb-4" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h3 style="font-size: 1.25rem; font-weight: 600;">Manajemen Jadwal Pelajaran</h3>
        <p style="color: var(--text-muted); font-size: 0.875rem;">Atur penugasan mengajar, relasi guru, kelas, dan mata pelajaran</p>
    </div>
    <button class="btn btn-primary" onclick="document.getElementById('add-modal').classList.remove('hidden')">
        <i class='bx bx-plus'></i> Buat Jadwal Baru
    </button>
</div>

@if(session('error'))
    <div style="background: rgba(239, 68, 68, 0.1); color: var(--danger); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid var(--danger);">
        <strong>Terjadi Bentrok!</strong> {{ session('error') }}
    </div>
@endif

<div class="card">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; text-align: left;">
            <thead>
                <tr style="border-bottom: 1px solid var(--border);">
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Hari & Waktu</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Guru</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Mata Pelajaran</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Kelas</th>
                    <th style="padding: 1rem; font-weight: 600; color: var(--text-muted);">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $sch)
                <tr style="border-bottom: 1px solid var(--border);">
                    <td style="padding: 1rem;">
                        <div style="font-weight: 600;">{{ $sch->hari }}</div>
                        <div style="font-size: 0.875rem; color: var(--text-muted);">{{ \Carbon\Carbon::parse($sch->start_time)->format('H:i') }} - {{ \Carbon\Carbon::parse($sch->end_time)->format('H:i') }}</div>
                    </td>
                    <td style="padding: 1rem; font-weight: 500;">{{ $sch->teacher->name ?? 'Terhapus' }}</td>
                    <td style="padding: 1rem;"><span style="background: var(--background); padding: 0.25rem 0.5rem; border-radius: 0.25rem; font-size: 0.875rem;">{{ $sch->subject->nama_mapel ?? 'Terhapus' }}</span></td>
                    <td style="padding: 1rem;">{{ $sch->kelas->nama_kelas ?? 'Terhapus' }}</td>
                    <td style="padding: 1rem;">
                        <div style="display: flex; gap: 0.5rem;">
                            <button onclick="openEditModal({{ $sch->id }})" class="btn" style="padding: 0.35rem 0.6rem; color: var(--royal-gold-hover); background: var(--gold-subtle); border: 1px solid var(--gold-border);">
                                <i class='bx bx-edit'></i>
                            </button>
                            <form action="{{ route('admin.schedules.destroy', $sch->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus jadwal ini?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn" style="padding: 0.25rem 0.5rem; color: var(--danger); background: rgba(239, 68, 68, 0.1);">
                                    <i class='bx bx-trash'></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" style="text-align: center; padding: 1rem;">Belum ada jadwal yang diatur.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Tambah -->
<div id="add-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Buat Jadwal Baru</h3>
        <form action="{{ route('admin.schedules.store') }}" method="POST">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Guru Pengajar</label>
                <select name="teacher_id" class="form-input" required>
                    <option value="">-- Pilih Guru --</option>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>
                <select name="subject_id" class="form-input" required>
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}" {{ old('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="class_id" class="form-input" required>
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" {{ old('class_id') == $c->id ? 'selected' : '' }}>{{ $c->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Hari</label>
                <select name="day" class="form-input" required>
                    <option value="">-- Pilih Hari --</option>
                    @foreach($days as $d)
                        <option value="{{ $d }}" {{ old('day') == $d ? 'selected' : '' }}>{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="start_time" class="form-input" value="{{ old('start_time') }}" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="end_time" class="form-input" value="{{ old('end_time') }}" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('add-modal').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal (satu modal dipakai semua jadwal) -->
<div id="edit-modal" class="hidden" style="position: fixed; inset: 0; background: rgba(0,0,0,0.5); display: flex; align-items: center; justify-content: center; z-index: 50;">
    <div class="card" style="width: 100%; max-width: 500px; max-height: 90vh; overflow-y: auto;">
        <h3 style="margin-bottom: 1rem; font-size: 1.125rem;">Edit Jadwal</h3>
        <form id="edit-form" action="" method="POST">
            @csrf
            @method('PUT')
            
            <div class="form-group">
                <label class="form-label">Guru Pengajar</label>
                <select name="teacher_id" class="form-input" required>
                    @foreach($teachers as $t)
                        <option value="{{ $t->id }}" >{{ $t->name }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Mata Pelajaran</label>
                <select name="subject_id" class="form-input" required>
                    @foreach($subjects as $sub)
                        <option value="{{ $sub->id }}" >{{ $sub->nama_mapel }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Kelas</label>
                <select name="class_id" class="form-input" required>
                    @foreach($classes as $c)
                        <option value="{{ $c->id }}" >{{ $c->nama_kelas }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label class="form-label">Hari</label>
                <select name="day" class="form-input" required>
                    @foreach($days as $d)
                        <option value="{{ $d }}" >{{ $d }}</option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 1rem;">
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Jam Mulai</label>
                    <input type="time" name="start_time" class="form-input" value="" required>
                </div>
                <div class="form-group" style="flex: 1;">
                    <label class="form-label">Jam Selesai</label>
                    <input type="time" name="end_time" class="form-input" value="" required>
                </div>
            </div>

            <div style="display: flex; justify-content: flex-end; gap: 0.5rem; margin-top: 1.5rem;">
                <button type="button" class="btn" onclick="document.getElementById('edit-modal').classList.add('hidden')" style="background: var(--surface); border: 1px solid var(--border);">Batal</button>
                <button type="submit" class="btn btn-primary">Update</button>
            </div>
        </form>
    </div>
</div>

<script>
const SCHEDULE_DATA = {!! json_encode($schedules->mapWithKeys(fn ($s) => [$s->id => ['guru_id' => $s->guru_id, 'subject_id' => $s->subject_id, 'class_id' => $s->kelas_id, 'day' => $s->hari, 'start_time' => \Carbon\Carbon::parse($s->start_time)->format('H:i'), 'end_time' => \Carbon\Carbon::parse($s->end_time)->format('H:i')]]), JSON_FORCE_OBJECT) !!};

function openEditModal(id) {
    const d = SCHEDULE_DATA[id];
    if (!d) return;

    const f = document.getElementById('edit-form');
    f.action = '/admin/schedules/' + id;
    f.teacher_id.value = d.guru_id;
    f.subject_id.value = d.subject_id;
    f.class_id.value = d.class_id;
    f.day.value = d.day;
    f.start_time.value = d.start_time;
    f.end_time.value = d.end_time;

    document.getElementById('edit-modal').classList.remove('hidden');
}
</script>

@if(session('error'))
<script>
    // Buka kembali modal tambah jika ada error
    document.addEventListener("DOMContentLoaded", function() {
        document.getElementById('add-modal').classList.remove('hidden');
    });
</script>
@endif
@endsection
